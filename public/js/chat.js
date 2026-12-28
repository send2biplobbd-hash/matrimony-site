(() => {
    "use strict";

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    const chat = window.I18N?.chat ?? {};
    const t = (key, fallback) => chat[key] ?? fallback;

    const thread = document.querySelector("[data-chat-thread]");

    if (thread) {
        const stream = thread.querySelector("[data-chat-stream]");
        const form = thread.querySelector("[data-chat-form]");
        const input = form?.querySelector('textarea[name="body"]');
        const pollUrl = thread.dataset.pollUrl;
        const sendUrl = thread.dataset.sendUrl;
        const selfId = Number(thread.dataset.selfId);
        let lastId = Number(thread.dataset.lastId || 0);
        let polling = false;

        const scrollToEnd = (smooth = false) => {
            if (!stream) {
                return;
            }

            stream.scrollTo({ top: stream.scrollHeight, behavior: smooth ? "smooth" : "auto" });
        };

        scrollToEnd();

        const appendMessage = (message) => {
            if (!stream || stream.querySelector(`[data-message-id="${message.id}"]`)) {
                return;
            }

            stream.querySelector("[data-chat-empty]")?.remove();

            const bubble = document.createElement("article");
            const mine = Number(message.sender_id) === selfId;
            bubble.className = `chat-bubble${mine ? " chat-bubble--mine" : ""}`;
            bubble.dataset.messageId = message.id;

            const body = document.createElement("p");
            body.textContent = message.body;

            const time = document.createElement("span");
            time.textContent = message.time;

            bubble.append(body, time);
            stream.append(bubble);
            lastId = Math.max(lastId, Number(message.id));
            scrollToEnd(mine);
        };

        const poll = async () => {
            if (polling || document.hidden) {
                return;
            }

            polling = true;

            try {
                const response = await fetch(`${pollUrl}?after=${lastId}`, {
                    headers: { Accept: "application/json" },
                    credentials: "same-origin",
                });

                if (response.ok) {
                    const data = await response.json();
                    (data.messages ?? []).forEach(appendMessage);
                }
            } catch {
                // Polling resumes on the next tick.
            } finally {
                polling = false;
            }
        };

        window.setInterval(poll, 3000);
        document.addEventListener("visibilitychange", () => {
            if (!document.hidden) {
                poll();
            }
        });

        if (form && input) {
            form.addEventListener("submit", async (event) => {
                event.preventDefault();

                const body = input.value.trim();

                if (!body) {
                    return;
                }

                const button = form.querySelector('button[type="submit"]');
                button.disabled = true;

                try {
                    const response = await fetch(sendUrl, {
                        method: "POST",
                        headers: {
                            Accept: "application/json",
                            "Content-Type": "application/x-www-form-urlencoded",
                            "X-CSRF-TOKEN": csrf,
                        },
                        body: new URLSearchParams({ body }),
                        credentials: "same-origin",
                    });

                    if (!response.ok) {
                        throw new Error("send failed");
                    }

                    const data = await response.json();
                    appendMessage(data.message);
                    input.value = "";
                    input.style.height = "auto";
                    input.focus();
                } catch {
                    window.showToast?.(t("send_error", "বার্তা পাঠানো যায়নি, আবার চেষ্টা করুন"));
                } finally {
                    button.disabled = false;
                }
            });

            input.addEventListener("input", () => {
                input.style.height = "auto";
                input.style.height = `${Math.min(input.scrollHeight, 120)}px`;
            });

            input.addEventListener("keydown", (event) => {
                if (event.key === "Enter" && !event.shiftKey) {
                    event.preventDefault();
                    form.requestSubmit();
                }
            });
        }
    }

    const incoming = document.querySelector("[data-incoming-calls]");

    if (incoming && !window.location.pathname.startsWith("/calls/")) {
        let currentId = null;

        const hide = () => {
            incoming.hidden = true;
            incoming.innerHTML = "";
            currentId = null;
        };

        const icons = {
            audio: '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
            video: '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg>',
        };

        const render = (call) => {
            if (currentId === call.id) {
                return;
            }

            currentId = call.id;
            incoming.hidden = false;
            incoming.innerHTML = "";

            const card = document.createElement("div");
            card.className = "incoming-call__card";

            const pulse = document.createElement("span");
            pulse.className = "incoming-call__pulse";
            pulse.innerHTML = icons[call.type] ?? icons.audio;

            const info = document.createElement("div");
            info.className = "incoming-call__info";

            const label = document.createElement("span");
            label.className = "incoming-call__label";
            label.textContent = t("incoming_label", ":type আসছে").replace(":type", call.type_label);

            const name = document.createElement("strong");
            name.textContent = call.caller_name;

            const code = document.createElement("span");
            code.textContent = call.caller_code ?? t("member", "সদস্য");

            info.append(label, name, code);

            const actions = document.createElement("div");
            actions.className = "incoming-call__actions";

            const accept = document.createElement("a");
            accept.className = "btn btn--primary btn--sm";
            accept.href = call.accept_url;
            accept.textContent = t("accept", "গ্রহণ করুন");

            const decline = document.createElement("button");
            decline.type = "button";
            decline.className = "btn btn--danger-soft btn--sm";
            decline.textContent = t("decline", "প্রত্যাখ্যান");
            decline.addEventListener("click", async () => {
                decline.disabled = true;

                try {
                    await fetch(call.decline_url, {
                        method: "POST",
                        headers: {
                            Accept: "application/json",
                            "Content-Type": "application/x-www-form-urlencoded",
                            "X-CSRF-TOKEN": csrf,
                        },
                        credentials: "same-origin",
                    });
                } catch {
                    // Ignore network errors; the ring expires on its own.
                }

                hide();
            });

            actions.append(accept, decline);
            card.append(pulse, info, actions);
            incoming.append(card);
        };

        const pollIncoming = async () => {
            if (document.hidden) {
                return;
            }

            try {
                const response = await fetch(incoming.dataset.url, {
                    headers: { Accept: "application/json" },
                    credentials: "same-origin",
                });

                if (!response.ok) {
                    return;
                }

                const data = await response.json();
                const call = data.calls?.[0];

                if (call) {
                    render(call);
                } else if (!incoming.hidden) {
                    hide();
                }
            } catch {
                // Keep the last state; retry on the next tick.
            }
        };

        window.setInterval(pollIncoming, 5000);
        pollIncoming();
    }
})();
