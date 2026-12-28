<footer class="site-footer">
    <div class="container">
        <div class="site-footer__main">
            <div>
                <x-brand />
                <p class="footer-desc">
                    {{ __('বাংলাদেশের পরিবারগুলোকে বিশ্বস্ত, গোপনীয় ও সম্মানজনক উপায়ে যোগ্য পাত্র-পাত্রীর সাথে যুক্ত করাই আমাদের লক্ষ্য।') }}
                </p>
                <ul class="footer-contact">
                    <li>
                        <x-icon name="map-pin" />
                        {{ __('বাড়ি ১২, রোড ৫, ধানমন্ডি, ঢাকা ১২০৫') }}
                    </li>
                    <li>
                        <x-icon name="phone" />
                        <a href="tel:+8809612123456">{{ \App\Support\Bengali::num('09612-123456') }}</a>
                    </li>
                    <li>
                        <x-icon name="mail" />
                        <a href="mailto:hello@jibonsongi.com">hello@jibonsongi.com</a>
                    </li>
                </ul>
                <div class="social-links">
                    <a href="#facebook" aria-label="{{ __('ফেসবুক') }}"><x-icon name="facebook" /></a>
                    <a href="#instagram" aria-label="{{ __('ইনস্টাগ্রাম') }}"><x-icon name="instagram" /></a>
                    <a href="#youtube" aria-label="{{ __('ইউটিউব') }}"><x-icon name="youtube" /></a>
                </div>
            </div>

            <div>
                <h3>{{ __('দ্রুত লিংক') }}</h3>
                <ul class="footer-links">
                    <li><a href="{{ route('profiles.index') }}">{{ __('পাত্র-পাত্রী ব্রাউজ') }}</a></li>
                    <li><a href="{{ route('register') }}">{{ __('বিনামূল্যে নিবন্ধন') }}</a></li>
                    <li><a href="{{ route('membership') }}">{{ __('সদস্যপদ ও মূল্য') }}</a></li>
                    <li><a href="{{ route('home') }}#success-stories">{{ __('সফল গল্প') }}</a></li>
                    <li><a href="{{ route('about') }}">{{ __('আমাদের সম্পর্কে') }}</a></li>
                </ul>
            </div>

            <div>
                <h3>{{ __('সহায়তা') }}</h3>
                <ul class="footer-links">
                    <li><a href="{{ route('contact') }}">{{ __('যোগাযোগ ও সহায়তা') }}</a></li>
                    <li><a href="{{ route('home') }}#faq">{{ __('সাধারণ জিজ্ঞাসা') }}</a></li>
                    <li><a href="{{ route('privacy') }}">{{ __('গোপনীয়তা নীতি') }}</a></li>
                    <li><a href="{{ route('terms') }}">{{ __('শর্তাবলি') }}</a></li>
                    <li><a href="{{ route('membership') }}#payments">{{ __('পেমেন্ট মাধ্যম') }}</a></li>
                </ul>
            </div>

            <div class="footer-newsletter">
                <h3>{{ __('নতুন সদস্যের খবর') }}</h3>
                <p>{{ __('মাসে একবার নতুন যাচাইকৃত প্রোফাইল ও বিয়ের পরামর্শ আপনার ইমেইলে পৌঁছে যাবে।') }}</p>
                <form class="newsletter-form" data-newsletter>
                    <label for="newsletter-email" class="sr-only">{{ __('ইমেইল ঠিকানা') }}</label>
                    <input id="newsletter-email" type="email" name="email" placeholder="{{ __('আপনার ইমেইল') }}" required>
                    <button type="submit" aria-label="{{ __('সাবস্ক্রাইব করুন') }}">
                        <x-icon name="send" />
                    </button>
                </form>
                <p style="margin-top: 0.7rem; font-size: 0.72rem;">{{ __('আমরা আপনার ইমেইল কারও সাথে শেয়ার করি না।') }}</p>
            </div>
        </div>

        <div class="site-footer__bottom">
            <span>{{ __('© :year :brand। সর্বস্বত্ব সংরক্ষিত।', ['year' => \App\Support\Bengali::num(now()->year), 'brand' => __('জীবনসঙ্গী')]) }}</span>
            <div class="footer-meta">
                <a href="{{ route('terms') }}">{{ __('শর্তাবলি') }}</a>
                <a href="{{ route('privacy') }}">{{ __('গোপনীয়তা') }}</a>
                <span>{{ __('ভালোবাসা ও বিশ্বাসে তৈরি') }}</span>
                <x-language-switch variant="footer" />
            </div>
        </div>
    </div>
</footer>
