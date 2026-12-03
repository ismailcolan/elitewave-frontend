<div
    id="ewChat"
    class="ew-chat"
    data-endpoint="{{ route('track') }}"
    data-page="{{ route('tracking.page') }}"
    data-quote-options="{{ route('chat.quote-options') }}"
    data-quote="{{ route('chat.quote') }}"
    data-enquiry="{{ route('chat.enquiry') }}"
    data-customer="{{ route('chat.customer') }}"
    data-log="{{ route('chat.log') }}"
    data-track-verify="{{ route('chat.track.verify') }}"
    data-quote-request="{{ route('chat.quote-request') }}"
    data-vehicles-suggest="{{ route('vehicles.suggest') }}"
    data-contact-url="{{ route('contact') }}"
    data-csrf="{{ csrf_token() }}"
>
    <section
        id="ewChatPanel"
        class="ew-chat__panel"
        role="dialog"
        aria-modal="false"
        aria-labelledby="ewChatTitle"
        aria-hidden="true"
    >
        <header class="ew-chat__header">
            <div class="ew-chat__brand">
                <span class="ew-chat__logo">
                    <img src="{{ asset('assets/images/loader-trans.png') }}" alt="EliteWave 360" width="38" height="38" decoding="async">
                </span>
                <span class="ew-chat__brand-text">
                    <span class="ew-chat__product">EliteWave 360</span>
                    <span class="ew-chat__title" id="ewChatTitle">ELWA360 Assistant</span>
                    <span class="ew-chat__presence">
                        <span class="ew-chat__presence-dot" aria-hidden="true"></span>
                        Online
                    </span>
                </span>
            </div>
            <div class="ew-chat__header-actions">
                <button type="button" class="ew-chat__icon-btn" data-ew-chat-clear title="Clear chat">
                    <i class="fas fa-trash-alt" aria-hidden="true"></i>
                    <span class="ew-chat__sr">Clear chat</span>
                </button>
                <button type="button" class="ew-chat__icon-btn" data-ew-chat-close title="Minimize chat">
                    <i class="fas fa-minus" aria-hidden="true"></i>
                    <span class="ew-chat__sr">Minimize chat</span>
                </button>
            </div>
        </header>

        <div class="ew-chat__messages" data-ew-chat-messages role="log" aria-live="polite" aria-relevant="additions"></div>

        <form class="ew-chat__composer" data-ew-chat-form autocomplete="off">
            <label class="ew-chat__sr" for="ewChatInput">Message</label>
            <input
                id="ewChatInput"
                class="ew-chat__input"
                type="text"
                name="message"
                maxlength="5000"
                placeholder="Type your message"
                autocomplete="off"
                enterkeyhint="send"
            >
            <button type="submit" class="ew-chat__send" data-ew-chat-send aria-label="Send" disabled>
                <i class="fas fa-paper-plane" aria-hidden="true"></i>
            </button>
        </form>
    </section>

    <button
        type="button"
        class="ew-chat__launcher"
        data-ew-chat-toggle
        aria-controls="ewChatPanel"
        aria-expanded="false"
        title="ELWA360 Assistant"
    >
        <img class="ew-chat__launcher-open ew-chat__launcher-bot" src="{{ asset('assets/images/bot/elwa-bot.png') }}" alt="" width="46" height="46" decoding="async">
        <i class="fas fa-times ew-chat__launcher-close" aria-hidden="true"></i>
        <span class="ew-chat__sr">ELWA360 Assistant</span>
    </button>
</div>
