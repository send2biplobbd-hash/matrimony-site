(() => {
    "use strict";

    const root = document.querySelector("[data-call]");

    if (!root) {
        return;
    }

    const csrf = root.dataset.csrf;
    const type = root.dataset.type;
    const isVideo = type === "video";
    const isCaller = root.dataset.isCaller === "1";
    const signalUrl = root.dataset.signalUrl;
    const pollUrl = root.dataset.pollUrl;
    const endUrl = root.dataset.endUrl;
    const backUrl = root.dataset.backUrl;

    const remote = root.querySelector("[data-call-remote]");
    const local = root.querySelector("[data-call-local]");
    const statusEl = root.querySelector("[data-call-status]");
    const timerEl = root.querySelector("[data-call-timer]");
    const placeholder = root.querySelector("[data-call-placeholder]");
    const muteBtn = root.querySelector("[data-call-mute]");
    const cameraBtn = root.querySelector("[data-call-camera]");
    const endBtn = root.querySelector("[data-call-end]");

    const callText = window.I18N?.call ?? {};
    const locale = window.I18N?.locale ?? root.dataset.locale ?? "bn";
    const t = (key, fallback) => callText[key] ?? fallback;
    const bengaliDigits = "০১২৩৪৫৬৭৮৯";
    const localizeDigits = (value) =>
        locale === "bn" ? String(value).replace(/\d/g, (digit) => bengaliDigits[Number(digit)]) : String(value);

    let pc = null;
    let stream = null;
    let lastSignalId = 0;
    let answered = false;
    let ended = false;
    let startedAt = null;
    let timer = null;
    let pollTimer = null;
    let remoteReady = false;
    let hasRemoteVideo = false;
    const queuedCandidates = [];

    const setStatus = (text) => {
        if (statusEl) {
            statusEl.textContent = text;
        }
    };

    const formatDuration = (seconds) => {
        const minutes = Math.floor(seconds / 60);
        const remainder = Math.floor(seconds % 60);
        return `${localizeDigits(String(minutes).padStart(2, "0"))}:${localizeDigits(String(remainder).padStart(2, "0"))}`;
    };

    const startTimer = (answeredAt = null) => {
        if (startedAt) {
            return;
        }

        startedAt = answeredAt ? new Date(answeredAt) : new Date();

        timer = window.setInterval(() => {
            const seconds = Math.max(0, (Date.now() - startedAt.getTime()) / 1000);

            if (timerEl) {
                timerEl.textContent = formatDuration(seconds);
            }
        }, 500);
    };

    const showConnected = (answeredAt = null) => {
        setStatus(t("connected", "সংযুক্ত হয়েছে"));
        startTimer(answeredAt);

        if (isVideo && hasRemoteVideo) {
            placeholder?.classList.add("is-hidden");
        }
    };

    const post = async (url, payload) => {
        const response = await fetch(url, {
            method: "POST",
            headers: {
                Accept: "application/json",
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrf,
            },
            body: JSON.stringify(payload),
            credentials: "same-origin",
        });

        if (!response.ok) {
            throw new Error("request failed");
        }

        return response.json();
    };

    const postSignal = (signalType, payload) =>
        post(signalUrl, { type: signalType, payload }).catch(() => {});

    const withTrailingLineBreak = (sdp) => {
        const text = String(sdp ?? "");
        return text.endsWith("\r\n") ? text : text + "\r\n";
    };

    const remoteDescription = (description) =>
        new RTCSessionDescription({
            type: description.type,
            sdp: withTrailingLineBreak(description.sdp),
        });

    const hangUp = async (notifyServer = true) => {
        if (ended) {
            return;
        }

        ended = true;
        window.clearInterval(pollTimer);
        window.clearInterval(timer);
        stream?.getTracks().forEach((track) => track.stop());
        pc?.close();

        if (notifyServer) {
            try {
                await post(endUrl, {});
            } catch {
                // The call page still returns to the conversation.
            }
        }

        window.location.href = backUrl;
    };

    const addQueuedCandidates = async () => {
        while (queuedCandidates.length > 0) {
            const candidate = queuedCandidates.shift();

            try {
                await pc.addIceCandidate(candidate);
            } catch {
                // Ignore candidates that arrive out of order.
            }
        }
    };

    const handleSignal = async (signal) => {
        lastSignalId = Math.max(lastSignalId, Number(signal.id));

        if (!pc) {
            return;
        }

        try {
            if (signal.type === "offer") {
                await pc.setRemoteDescription(remoteDescription(signal.payload.sdp));
                remoteReady = true;
                await addQueuedCandidates();

                const answer = await pc.createAnswer();
                await pc.setLocalDescription(answer);
                await postSignal("answer", {
                    sdp: {
                        type: pc.localDescription.type,
                        sdp: withTrailingLineBreak(pc.localDescription.sdp),
                    },
                });
                answered = true;
                showConnected();
            } else if (signal.type === "answer") {
                if (answered) {
                    return;
                }

                await pc.setRemoteDescription(remoteDescription(signal.payload.sdp));
                remoteReady = true;
                await addQueuedCandidates();
                answered = true;
                showConnected();
            } else if (signal.type === "candidate" && signal.payload?.candidate) {
                const candidate = new RTCIceCandidate(signal.payload.candidate);

                if (remoteReady) {
                    await pc.addIceCandidate(candidate);
                } else {
                    queuedCandidates.push(candidate);
                }
            }
        } catch {
            setStatus(t("signal_error", "সংযোগে সমস্যা হচ্ছে…"));
        }
    };

    const pollSignals = async () => {
        if (ended) {
            return;
        }

        try {
            const response = await fetch(`${pollUrl}?after=${lastSignalId}`, {
                headers: { Accept: "application/json" },
                credentials: "same-origin",
            });

            if (!response.ok) {
                return;
            }

            const data = await response.json();

            for (const signal of data.signals ?? []) {
                await handleSignal(signal);
            }

            if (["ended", "declined", "missed"].includes(data.status)) {
                setStatus(
                    data.status === "declined"
                        ? t("declined", "কল প্রত্যাখ্যাত হয়েছে")
                        : t("ended", "কল শেষ হয়েছে"),
                );
                await hangUp(false);
                return;
            }

            if (data.status === "active") {
                answered = true;
                showConnected(data.answered_at);
            }
        } catch {
            // Retry on the next tick.
        }
    };

    const setupPeer = () => {
        pc = new RTCPeerConnection({
            iceServers: [
                { urls: "stun:stun.l.google.com:19302" },
                { urls: "stun:stun1.l.google.com:19302" },
            ],
        });

        stream.getTracks().forEach((track) => pc.addTrack(track, stream));

        pc.ontrack = (event) => {
            const [remoteStream] = event.streams;

            if (remote) {
                remote.srcObject = remoteStream;
            }

            if (remoteStream?.getVideoTracks().length > 0) {
                hasRemoteVideo = true;
                placeholder?.classList.add("is-hidden");
                setStatus(t("connected", "সংযুক্ত হয়েছে"));
            }
        };

        pc.onicecandidate = (event) => {
            if (event.candidate) {
                postSignal("candidate", { candidate: event.candidate.toJSON() });
            }
        };

        pc.onconnectionstatechange = () => {
            if (pc.connectionState === "connected") {
                showConnected();
            }

            if (pc.connectionState === "failed") {
                setStatus(t("failed", "সংযোগ ব্যর্থ হয়েছে"));
            }
        };
    };

    const startMedia = async () => {
        try {
            stream = await navigator.mediaDevices.getUserMedia({ audio: true, video: isVideo });
        } catch {
            if (isVideo) {
                try {
                    stream = await navigator.mediaDevices.getUserMedia({ audio: true, video: false });
                    root.classList.add("is-audio-only");
                    setStatus(t("camera_fallback", "ক্যামেরা পাওয়া যায়নি — অডিওতে চলছে"));
                } catch {
                    setStatus(t("permission", "মাইক ও ক্যামেরার অনুমতি প্রয়োজন"));
                    return false;
                }
            } else {
                setStatus(t("mic_permission", "মাইকের অনুমতি প্রয়োজন"));
                return false;
            }
        }

        if (local && isVideo) {
            local.srcObject = stream;
        }

        setupPeer();
        return true;
    };

    (async () => {
        if (!navigator.mediaDevices?.getUserMedia) {
            setStatus(t("unsupported", "এই ব্রাউজারে কল সমর্থিত নয়"));
            return;
        }

        const ready = await startMedia();

        if (!ready) {
            return;
        }

        pollTimer = window.setInterval(pollSignals, 1500);

        if (isCaller) {
            const offer = await pc.createOffer();
            await pc.setLocalDescription(offer);
            await postSignal("offer", {
                sdp: {
                    type: pc.localDescription.type,
                    sdp: withTrailingLineBreak(pc.localDescription.sdp),
                },
            });
            setStatus(t("ringing", "রিং হচ্ছে…"));
        } else {
            setStatus(t("connecting", "কল সংযুক্ত হচ্ছে…"));
        }

        pollSignals();
    })();

    muteBtn?.addEventListener("click", () => {
        if (!stream) {
            return;
        }

        const wasEnabled = stream.getAudioTracks().some((track) => track.enabled);
        stream.getAudioTracks().forEach((track) => {
            track.enabled = !wasEnabled;
        });

        muteBtn.classList.toggle("is-off", wasEnabled);
        muteBtn.setAttribute("aria-pressed", String(wasEnabled));

        const label = muteBtn.querySelector("span");
        if (label) {
            label.textContent = wasEnabled ? t("unmute", "আনমিউট") : t("mute", "মিউট");
        }
    });

    cameraBtn?.addEventListener("click", () => {
        if (!stream) {
            return;
        }

        const wasEnabled = stream.getVideoTracks().some((track) => track.enabled);
        stream.getVideoTracks().forEach((track) => {
            track.enabled = !wasEnabled;
        });

        cameraBtn.classList.toggle("is-off", wasEnabled);
        cameraBtn.setAttribute("aria-pressed", String(wasEnabled));
        local?.classList.toggle("is-hidden", wasEnabled);

        const label = cameraBtn.querySelector("span");
        if (label) {
            label.textContent = wasEnabled ? t("camera_on", "ক্যামেরা চালু") : t("camera_off", "ক্যামেরা বন্ধ");
        }
    });

    endBtn?.addEventListener("click", () => hangUp());

    window.addEventListener("pagehide", () => {
        if (ended || !stream) {
            return;
        }

        const payload = new FormData();
        payload.append("_token", csrf);
        navigator.sendBeacon?.(endUrl, payload);
    });
})();
