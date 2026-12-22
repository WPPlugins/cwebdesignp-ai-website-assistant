/**
 * Free widget client source, maintained by CP Web Design.
 * GPL-2.0-or-later. Loaded directly by WordPress; no build step required.
 */
(() => {
    'use strict';
    if (!window.CPChatbotFree || !window.crypto || !crypto.getRandomValues || document.querySelector('.cpfree-wrap'))
        return;
    const dict = {
        en: {
            chat: 'Chat',
            title: 'Website assistant',
            notice: 'AI answers may be inaccurate. Messages are processed by CP ChatBot and its AI provider. Do not enter sensitive information.',
            hello: 'Hello! How can I help?',
            ask: 'Ask a question',
            send: 'Send',
            newChat: 'New chat',
            you: 'You',
            thinking: 'Thinking…',
            short: 'Please shorten your question.',
            error: 'Chat temporarily unavailable.',
            limit: 'Free message or conversation limit reached.',
            session: 'This session has reached its limit. Start a new chat.',
            language: 'Chat language',
            auto: 'Automatic',
            close: 'Close chat'
        },
        ro: {
            chat: 'Discută',
            title: 'Asistent virtual',
            notice: 'Răspunsurile AI pot fi inexacte. Mesajele sunt procesate de CP ChatBot și furnizorul său AI. Nu introduce informații sensibile.',
            hello: 'Bună! Cu ce te pot ajuta?',
            ask: 'Scrie o întrebare',
            send: 'Trimite',
            newChat: 'Conversație nouă',
            you: 'Tu',
            thinking: 'Se procesează…',
            short: 'Te rog să scurtezi întrebarea.',
            error: 'Chatul este temporar indisponibil.',
            limit: 'Limita de mesaje sau conversații gratuite a fost atinsă.',
            session: 'Ai atins limita acestei sesiuni. Începe o conversație nouă.',
            language: 'Limba chatului',
            auto: 'Automat',
            close: 'Închide chatul'
        },
        ru: {
            chat: 'Чат',
            title: 'Виртуальный помощник',
            notice: 'Ответы ИИ могут быть неточными. Сообщения обрабатываются CP ChatBot и его поставщиком ИИ. Не вводите конфиденциальные данные.',
            hello: 'Здравствуйте! Чем могу помочь?',
            ask: 'Задайте вопрос',
            send: 'Отправить',
            newChat: 'Новый чат',
            you: 'Вы',
            thinking: 'Обработка…',
            short: 'Пожалуйста, сократите вопрос.',
            error: 'Чат временно недоступен.',
            limit: 'Достигнут лимит бесплатных сообщений или диалогов.',
            session: 'Достигнут лимит этой сессии. Начните новый чат.',
            language: 'Язык чата',
            auto: 'Автоматически',
            close: 'Закрыть чат'
        }
    };
    Object.assign(dict, {
        "de": {
            "chat": "Chat",
            "title": "Website-Assistent",
            "notice": "KI-Antworten können ungenau sein. Nachrichten werden von CP ChatBot und seinem KI-Anbieter verarbeitet. Geben Sie keine sensiblen Daten ein.",
            "hello": "Hallo! Wie kann ich Ihnen helfen?",
            "ask": "Stellen Sie eine Frage",
            "send": "Senden",
            "newChat": "Neuer Chat",
            "you": "Sie",
            "thinking": "Antwort wird vorbereitet…",
            "short": "Bitte kürzen Sie Ihre Frage.",
            "error": "Chat vorübergehend nicht verfügbar.",
            "limit": "Das kostenlose Nachrichten- oder Gesprächslimit ist erreicht.",
            "session": "Das Sitzungslimit ist erreicht. Starten Sie einen neuen Chat.",
            "language": "Chat-Sprache",
            "auto": "Automatisch",
            "close": "Chat schließen"
        },
        "fr": {
            "chat": "Chat",
            "title": "Assistant du site",
            "notice": "Les réponses de l’IA peuvent être inexactes. Les messages sont traités par CP ChatBot et son fournisseur d’IA. Ne saisissez pas de données sensibles.",
            "hello": "Bonjour ! Comment puis-je vous aider ?",
            "ask": "Posez une question",
            "send": "Envoyer",
            "newChat": "Nouvelle conversation",
            "you": "Vous",
            "thinking": "Réponse en préparation…",
            "short": "Veuillez raccourcir votre question.",
            "error": "Chat temporairement indisponible.",
            "limit": "La limite gratuite de messages ou de conversations est atteinte.",
            "session": "La limite de cette session est atteinte. Démarrez une nouvelle conversation.",
            "language": "Langue du chat",
            "auto": "Automatique",
            "close": "Fermer le chat"
        },
        "es": {
            "chat": "Chat",
            "title": "Asistente del sitio",
            "notice": "Las respuestas de IA pueden ser inexactas. CP ChatBot y su proveedor de IA procesan los mensajes. No introduzcas datos sensibles.",
            "hello": "¡Hola! ¿Cómo puedo ayudarte?",
            "ask": "Escribe una pregunta",
            "send": "Enviar",
            "newChat": "Nuevo chat",
            "you": "Tú",
            "thinking": "Preparando respuesta…",
            "short": "Acorta tu pregunta, por favor.",
            "error": "Chat temporalmente no disponible.",
            "limit": "Se alcanzó el límite gratuito de mensajes o conversaciones.",
            "session": "Se alcanzó el límite de esta sesión. Inicia un nuevo chat.",
            "language": "Idioma del chat",
            "auto": "Automático",
            "close": "Cerrar chat"
        },
        "it": {
            "chat": "Chat",
            "title": "Assistente del sito",
            "notice": "Le risposte dell’IA possono essere inesatte. I messaggi sono elaborati da CP ChatBot e dal suo fornitore di IA. Non inserire dati sensibili.",
            "hello": "Ciao! Come posso aiutarti?",
            "ask": "Scrivi una domanda",
            "send": "Invia",
            "newChat": "Nuova chat",
            "you": "Tu",
            "thinking": "Preparazione della risposta…",
            "short": "Accorcia la domanda.",
            "error": "Chat temporaneamente non disponibile.",
            "limit": "Hai raggiunto il limite gratuito di messaggi o conversazioni.",
            "session": "Hai raggiunto il limite della sessione. Avvia una nuova chat.",
            "language": "Lingua della chat",
            "auto": "Automatico",
            "close": "Chiudi chat"
        },
        "pt": {
            "chat": "Chat",
            "title": "Assistente do site",
            "notice": "As respostas de IA podem ser imprecisas. As mensagens são processadas pelo CP ChatBot e pelo seu fornecedor de IA. Não introduza dados sensíveis.",
            "hello": "Olá! Como posso ajudar?",
            "ask": "Escreva uma pergunta",
            "send": "Enviar",
            "newChat": "Nova conversa",
            "you": "Você",
            "thinking": "A preparar a resposta…",
            "short": "Encurte a sua pergunta.",
            "error": "Chat temporariamente indisponível.",
            "limit": "O limite gratuito de mensagens ou conversas foi atingido.",
            "session": "O limite desta sessão foi atingido. Inicie uma nova conversa.",
            "language": "Idioma do chat",
            "auto": "Automático",
            "close": "Fechar chat"
        },
        "nl": {
            "chat": "Chat",
            "title": "Website-assistent",
            "notice": "AI-antwoorden kunnen onjuist zijn. Berichten worden verwerkt door CP ChatBot en zijn AI-provider. Voer geen gevoelige gegevens in.",
            "hello": "Hallo! Hoe kan ik u helpen?",
            "ask": "Stel een vraag",
            "send": "Versturen",
            "newChat": "Nieuw gesprek",
            "you": "U",
            "thinking": "Antwoord voorbereiden…",
            "short": "Maak uw vraag korter.",
            "error": "Chat tijdelijk niet beschikbaar.",
            "limit": "De gratis bericht- of gesprekslimiet is bereikt.",
            "session": "De sessielimiet is bereikt. Start een nieuw gesprek.",
            "language": "Chattaal",
            "auto": "Automatisch",
            "close": "Chat sluiten"
        },
        "pl": {
            "chat": "Czat",
            "title": "Asystent strony",
            "notice": "Odpowiedzi AI mogą być niedokładne. Wiadomości przetwarzają CP ChatBot i jego dostawca AI. Nie podawaj danych wrażliwych.",
            "hello": "Dzień dobry! W czym mogę pomóc?",
            "ask": "Zadaj pytanie",
            "send": "Wyślij",
            "newChat": "Nowa rozmowa",
            "you": "Ty",
            "thinking": "Przygotowywanie odpowiedzi…",
            "short": "Skróć pytanie.",
            "error": "Czat chwilowo niedostępny.",
            "limit": "Osiągnięto limit bezpłatnych wiadomości lub rozmów.",
            "session": "Osiągnięto limit sesji. Rozpocznij nową rozmowę.",
            "language": "Język czatu",
            "auto": "Automatycznie",
            "close": "Zamknij czat"
        }
    });
    for (const [k, v] of Object.entries({
        "en": "Recent messages are sent again for context. New chat clears context.",
        "ro": "Mesajele recente sunt retransmise pentru context. O conversație nouă șterge contextul.",
        "ru": "Недавние сообщения повторно передаются для контекста. Новый чат очищает контекст.",
        "de": "Letzte Nachrichten werden erneut als Kontext übertragen. Ein neuer Chat löscht den Kontext.",
        "fr": "Les messages récents sont renvoyés pour le contexte. Une nouvelle conversation efface le contexte.",
        "es": "Los mensajes recientes se reenvían como contexto. Un nuevo chat borra el contexto.",
        "it": "I messaggi recenti vengono reinviati come contesto. Una nuova chat cancella il contesto.",
        "pt": "As mensagens recentes são reenviadas como contexto. Uma nova conversa limpa o contexto.",
        "nl": "Recente berichten worden opnieuw verzonden als context. Een nieuw gesprek wist de context.",
        "pl": "Ostatnie wiadomości są ponownie wysyłane jako kontekst. Nowy czat usuwa kontekst."
    })) {
        if (dict[k])
            dict[k].notice += " " + v;
    }
    const CP105_NAMES = {
        "en": "English",
        "de": "Deutsch",
        "fr": "Français",
        "es": "Español",
        "it": "Italiano",
        "pt": "Português",
        "nl": "Nederlands",
        "pl": "Polski",
        "ro": "Română",
        "ru": "Русский"
    };
    const CP105_HINTS = {
        "en": [
            "hello", "thanks", "please", "what", "which", "how", "where", "when", "would", "could", "prices", "services", "offer", "opening", "hours"
        ],
        "ro": [
            "bună", "buna", "salut", "mulțumesc", "multumesc", "vreau", "doresc", "aveți", "aveti", "prețuri", "preturi", "servicii", "oferiti", "oferiți", "programare", "română"
        ],
        "ru": [
            "здравствуйте", "привет", "спасибо", "сколько", "какие", "услуги", "цены", "можете", "пожалуйста"
        ],
        "de": [
            "guten", "tag", "danke", "bitte", "welche", "wieviel", "können", "sie", "dienstleistungen", "öffnungszeiten", "preise", "anbieten"
        ],
        "fr": [
            "bonjour", "merci", "veuillez", "quels", "quelles", "combien", "proposez", "tarifs", "horaires", "rendezvous", "français"
        ],
        "es": [
            "hola", "gracias", "cuánto", "cuáles", "ofrecen", "precios", "horario", "puedo", "español", "quisiera"
        ],
        "it": [
            "ciao", "buongiorno", "grazie", "quanto", "quali", "offrite", "prezzi", "orari", "vorrei", "italiano"
        ],
        "pt": [
            "olá", "obrigado", "obrigada", "vocês", "preços", "horários", "gostaria", "quanto", "serviços", "português"
        ],
        "nl": [
            "goedemorgen", "bedankt", "graag", "welke", "hoeveel", "bieden", "prijzen", "openingstijden", "nederlands"
        ],
        "pl": [
            "dzień", "dobry", "dziękuję", "proszę", "jakie", "ile", "kosztuje", "usługi", "ceny", "godziny", "polski"
        ]
    };
    function cp105Detect(text, fallback) { const words = String(text).toLowerCase().match(/\p{L}+/gu) || []; if (/[\u0400-\u052f]/u.test(text))
        return 'ru'; const scores = Object.entries(CP105_HINTS).map(([l, h]) => [l, [...new Set(words)].filter(w => h.includes(w)).length]).sort((a, b) => b[1] - a[1]); return scores[0][1] >= 2 && scores[0][1] > scores[1][1] ? scores[0][0] : fallback; }
    const language = s => String(s || '').toLowerCase().split(/[-_]/)[0];
    const pageLanguage = () => { const l = language(document.documentElement.lang); return Object.prototype.hasOwnProperty.call(dict, l) ? l : 'en'; };
    let lang = pageLanguage();
    const t = k => dict[lang][k];
    const el = (tag, text, cls) => { const n = document.createElement(tag); if (text)
        n.textContent = text; if (cls)
        n.className = cls; return n; };
    function rgb(v) { const m = String(v || '').match(/^rgba?\(\s*([\d.]+)[,\s]+([\d.]+)[,\s]+([\d.]+)(?:\s*[,/]\s*([\d.]+))?\s*\)$/i); if (!m || m[4] !== undefined && Number(m[4]) < .95)
        return null; const a = m.slice(1, 4).map(Number); return a.every(x => Number.isFinite(x) && x >= 0 && x <= 255) ? a : null; }
    function luminance(c) { return c.map(x => { x = x / 255; return x <= .04045 ? x / 12.92 : ((x + .055) / 1.055) ** 2.4; }).reduce((s, x, i) => s + x * [.2126, .7152, .0722][i], 0); }
    const cssColor = c => `rgb(${c.map(Math.round).join(',')})`;
    function palette() {
        const body = getComputedStyle(document.body);
        const root = getComputedStyle(document.documentElement);
        let bg = rgb(body.backgroundColor) || rgb(root.backgroundColor) || [255, 255, 255];
        if (luminance(bg) < .12)
            bg = [249, 248, 247];
        let ink = rgb(body.color) || [30, 31, 34];
        if ((Math.max(luminance(bg), luminance(ink)) + .05) / (Math.min(luminance(bg), luminance(ink)) + .05) < 4.5)
            ink = luminance(bg) > .18 ? [20, 20, 20] : [255, 255, 255];
        let accent = null;
        const selectors = [
            'main .wp-block-button__link', 'main .wp-element-button', 'main a[class*="button"]', 'main a[class*="btn"]', '.wp-block-button__link', '.wp-element-button', '.kb-button', '.uagb-buttons-repeater', '.guten-button', 'header a[class*="button"]', 'a[class*="button"]', 'button'
        ];
        for (const sel of selectors) {
            for (const node of Array.from(document.querySelectorAll(sel)).slice(0, 40)) {
                if (node.closest('.cpfree-wrap,#wpadminbar,[role="dialog"],#cookie-notice,[class*="cookie"],[class*="consent"], [class*="hostinger"]'))
                    continue;
                const r = node.getBoundingClientRect(), s = getComputedStyle(node);
                if (r.width < 40 || r.height < 20 || s.visibility === 'hidden' || s.display === 'none')
                    continue;
                const c = rgb(s.backgroundColor);
                if (c && luminance(c) < .86) {
                    accent = c;
                    break;
                }
            }
            if (accent)
                break;
        }
        if (!accent) {
            for (const k of ['--wp--preset--color--primary', '--wp--preset--color--accent', '--global-palette1', '--ast-global-color-0']) {
                const val = root.getPropertyValue(k).trim();
                if (!val)
                    continue;
                const probe = el('span');
                probe.style.color = val;
                if (!probe.style.color)
                    continue;
                probe.hidden = true;
                document.body.append(probe);
                const c = rgb(getComputedStyle(probe).color);
                probe.remove();
                if (c && luminance(c) < .86) {
                    accent = c;
                    break;
                }
            }
        }
        if (!accent)
            accent = [8, 126, 117];
        const l = luminance(accent);
        const on = (l + .05) / .05 >= 1.05 / (l + .05) ? [0, 0, 0] : [255, 255, 255];
        const surface = bg.map(x => Math.round(x * .22 + 255 * .78));
        if ((Math.max(luminance(surface), luminance(ink)) + .05) / (Math.min(luminance(surface), luminance(ink)) + .05) < 4.5)
            ink = [20, 20, 20];
        return {
            accent: cssColor(accent),
            on: cssColor(on),
            ink: cssColor(ink),
            surface: cssColor(surface),
            font: body.fontFamily || 'system-ui'
        };
    }
    const colors = palette();
    const prefs = CPChatbotFree.design || {};
    if (/^#[0-9a-f]{6}$/i.test(prefs.accent || '')) {
        const a = prefs.accent.slice(1).match(/../g).map(x => parseInt(x, 16));
        colors.accent = cssColor(a);
        colors.on = luminance(a) > .179 ? '#000' : '#fff';
    }
    const wrap = el('div', '', 'cpfree-wrap');
    for (const [k, v] of Object.entries(colors))
        wrap.style.setProperty('--cpfree-' + k, v);
    const toggle = el('button', t('chat'), 'cpfree-toggle');
    toggle.type = 'button';
    toggle.setAttribute('aria-expanded', 'false');
    toggle.setAttribute('aria-controls', 'cpfree-panel');
    const panel = el('section', '', 'cpfree-panel');
    panel.id = 'cpfree-panel';
    panel.hidden = true;
    panel.setAttribute('aria-label', 'CP ChatBot');
    const heading = el('div', '', 'cpfree-heading');
    const title = el('h2', t('title'));
    const close = el('button', '×', 'cpfree-close');
    close.type = 'button';
    close.setAttribute('aria-label', t('close'));
    const brand = [prefs.name, document.querySelector('meta[property="og:site_name"]')?.content, CPChatbotFree.siteName, document.querySelector('.site-title a,.site-title')?.textContent, document.querySelector('header img.custom-logo,header .site-logo img,header img[class*=logo],.custom-logo')?.alt, document.querySelector('meta[name=application-name]')?.content].map(v => String(v || '').trim()).find(v => v && !/^(?:logo|site|website|home|wordpress|website assistant)$/i.test(v))?.slice(0, 60) || '';
    if (brand)
        title.textContent = brand;
    const logoNode = document.querySelector('header img.custom-logo,header .site-logo img,header img[class*=logo],.custom-logo');
    if (logoNode) {
        try {
            const u = new URL(logoNode.currentSrc || logoNode.src, location.href);
            if (u.origin === location.origin && u.protocol === 'https:') {
                const logo = el('img', '', 'cpfree-logo');
                logo.src = u.href;
                logo.alt = '';
                logo.addEventListener('error', () => logo.remove());
                heading.append(logo);
            }
        }
        catch { }
    }
    heading.append(title, close);
    const log = el('div', '', 'cpfree-log');
    log.setAttribute('aria-live', 'polite');
    const notice = el('p', t('notice'), 'cpfree-notice');
    const noticeSummaryLabels = {
        "en": "AI can make mistakes. Privacy details",
        "ro": "AI poate greși. Detalii de confidențialitate",
        "ru": "ИИ может ошибаться. Конфиденциальность",
        "de": "KI kann Fehler machen. Datenschutz",
        "fr": "L’IA peut se tromper. Confidentialité",
        "es": "La IA puede equivocarse. Privacidad",
        "it": "L’IA può sbagliare. Privacy",
        "pt": "A IA pode errar. Privacidade",
        "nl": "AI kan fouten maken. Privacy",
        "pl": "AI może się mylić. Prywatność"
    };
    const noticeSummary = el('summary', noticeSummaryLabels[lang] || noticeSummaryLabels.en);
    const privacyLabels = {
        en: 'Privacy',
        ro: 'Confidențialitate',
        ru: 'Конфиденциальность',
        de: 'Datenschutz',
        fr: 'Confidentialité',
        es: 'Privacidad',
        it: 'Privacy',
        pt: 'Privacidade',
        nl: 'Privacy',
        pl: 'Prywatność'
    };
    const privacyLink = el('a', (privacyLabels[lang] || privacyLabels.en) + ' / CP ChatBot', 'cpfree-notice');
    privacyLink.href = 'https://chat.cwebdesignp.com/index.php?cp_privacy=1';
    try {
        const url = new URL(CPChatbotFree.privacyUrl);
        if (url.origin === 'https://chat.cwebdesignp.com' && url.pathname === '/index.php' && url.searchParams.get('cp_privacy') === '1')
            privacyLink.href = url.href;
    }
    catch { }
    const sitePrivacyLink = el('a', '', 'cpfree-notice');
    sitePrivacyLink.hidden = true;
    try {
        const url = new URL(CPChatbotFree.sitePrivacyUrl);
        if (url.origin === location.origin && url.protocol === 'https:') {
            sitePrivacyLink.href = url.href;
            sitePrivacyLink.hidden = false;
            sitePrivacyLink.target = '_blank';
            sitePrivacyLink.rel = 'noopener noreferrer';
        }
    }
    catch { }
    privacyLink.target = '_blank';
    privacyLink.rel = 'noopener noreferrer';
    const select = el('select', '', 'cpfree-lang');
    [['auto', t('auto')], ...Object.entries(CP105_NAMES)].forEach(([v, label]) => { const opt = el('option', label); opt.value = v; select.append(opt); });
    select.setAttribute('aria-label', t('language'));
    const form = el('form');
    const input = el('input');
    input.type = 'text';
    input.maxLength = 300;
    input.required = true;
    input.placeholder = t('ask');
    input.setAttribute('aria-label', t('ask'));
    const send = el('button', t('send'));
    send.type = 'submit';
    const newChat = el('button', t('newChat'), 'cpfree-new');
    newChat.type = 'button';
    let session = '', context = '', busy = false, greeting = null;
    // Enquiry form is separate from the chat prompt; no contact fields go to AI.
    const leadWords = {
        en: [
            'Request contact', 'Name', 'Email', 'Phone (optional)', 'Your request', 'I agree to share these details with this business via CP ChatBot so it can respond to my enquiry.', 'Send request', 'Request saved. The business can now review it.', 'Could not save the request. Please try again later.', 'This chat already has a request.', 'Enquiry limit reached. Please use the website contact page.', 'Start a new chat to request contact.'
        ],
        ro: [
            'Solicită contact', 'Nume', 'E-mail', 'Telefon (opțional)', 'Solicitarea ta', 'Sunt de acord să transmit aceste date companiei prin CP ChatBot pentru a primi un răspuns la solicitare.', 'Trimite solicitarea', 'Solicitarea a fost salvată. Compania o poate consulta.', 'Solicitarea nu a putut fi salvată. Încearcă mai târziu.', 'Această conversație are deja o solicitare.', 'Limita solicitărilor a fost atinsă. Folosește pagina de contact.', 'Începe o conversație nouă pentru a solicita contact.'
        ],
        ru: [
            'Запросить связь', 'Имя', 'Эл. почта', 'Телефон (необязательно)', 'Ваш запрос', 'Я согласен передать эти данные компании через CP ChatBot для ответа на мой запрос.', 'Отправить запрос', 'Запрос сохранён. Компания может его просмотреть.', 'Не удалось сохранить запрос. Попробуйте позже.', 'В этом чате уже есть запрос.', 'Лимит запросов достигнут. Используйте страницу контактов.', 'Начните новый чат для запроса связи.'
        ],
        de: [
            'Kontakt anfragen', 'Name', 'E-Mail', 'Telefon (optional)', 'Ihre Anfrage', 'Ich stimme zu, dass diese Daten über CP ChatBot zur Beantwortung meiner Anfrage an das Unternehmen übermittelt werden.', 'Anfrage senden', 'Anfrage gespeichert. Das Unternehmen kann sie einsehen.', 'Anfrage konnte nicht gespeichert werden. Bitte später versuchen.', 'Für diesen Chat liegt bereits eine Anfrage vor.', 'Anfragelimit erreicht. Bitte nutzen Sie die Kontaktseite.', 'Starten Sie einen neuen Chat.'
        ],
        fr: [
            'Demander un contact', 'Nom', 'E-mail', 'Téléphone (facultatif)', 'Votre demande', 'J’accepte de transmettre ces données à cette entreprise via CP ChatBot pour répondre à ma demande.', 'Envoyer la demande', 'Demande enregistrée. L’entreprise peut la consulter.', 'Impossible d’enregistrer la demande. Réessayez plus tard.', 'Ce chat contient déjà une demande.', 'Limite atteinte. Utilisez la page de contact.', 'Commencez une nouvelle conversation.'
        ],
        es: [
            'Solicitar contacto', 'Nombre', 'Correo electrónico', 'Teléfono (opcional)', 'Tu solicitud', 'Acepto compartir estos datos con la empresa a través de CP ChatBot para recibir respuesta a mi solicitud.', 'Enviar solicitud', 'Solicitud guardada. La empresa puede consultarla.', 'No se pudo guardar. Inténtalo más tarde.', 'Este chat ya tiene una solicitud.', 'Límite alcanzado. Usa la página de contacto.', 'Inicia un nuevo chat.'
        ],
        it: [
            'Richiedi contatto', 'Nome', 'Email', 'Telefono (facoltativo)', 'La tua richiesta', 'Acconsento a condividere questi dati con l’azienda tramite CP ChatBot per ricevere una risposta.', 'Invia richiesta', 'Richiesta salvata. L’azienda può consultarla.', 'Impossibile salvare. Riprova più tardi.', 'Questa chat contiene già una richiesta.', 'Limite raggiunto. Usa la pagina contatti.', 'Avvia una nuova chat.'
        ],
        pt: [
            'Solicitar contacto', 'Nome', 'E-mail', 'Telefone (opcional)', 'O seu pedido', 'Aceito partilhar estes dados com a empresa através do CP ChatBot para responder ao meu pedido.', 'Enviar pedido', 'Pedido guardado. A empresa pode consultá-lo.', 'Não foi possível guardar. Tente mais tarde.', 'Esta conversa já tem um pedido.', 'Limite atingido. Use a página de contacto.', 'Inicie uma nova conversa.'
        ],
        nl: [
            'Contact aanvragen', 'Naam', 'E-mail', 'Telefoon (optioneel)', 'Uw verzoek', 'Ik stem ermee in deze gegevens via CP ChatBot met het bedrijf te delen om mijn verzoek te beantwoorden.', 'Verzoek versturen', 'Verzoek opgeslagen. Het bedrijf kan het bekijken.', 'Opslaan mislukt. Probeer later opnieuw.', 'Deze chat heeft al een verzoek.', 'Limiet bereikt. Gebruik de contactpagina.', 'Start een nieuw gesprek.'
        ],
        pl: [
            'Poproś o kontakt', 'Imię i nazwisko', 'E-mail', 'Telefon (opcjonalnie)', 'Twoje zapytanie', 'Zgadzam się na przekazanie tych danych firmie przez CP ChatBot w celu odpowiedzi na moje zapytanie.', 'Wyślij zapytanie', 'Zapytanie zapisane. Firma może je odczytać.', 'Nie udało się zapisać. Spróbuj później.', 'Ta rozmowa ma już zapytanie.', 'Limit osiągnięty. Użyj strony kontaktowej.', 'Rozpocznij nową rozmowę.'
        ]
    };
    let leadTicket = '', leadSent = false, leadBusy = false;
    const leadBox = el('details', '', 'cpfree-lead');
    leadBox.hidden = true;
    const leadSummary = el('summary');
    const leadForm = el('form', '', 'cpfree-lead-form');
    const leadFields = {};
    const leadLabels = [];
    for (const [key, type, max] of [['name', 'text', 40], ['email', 'email', 254], ['phone', 'tel', 40], ['message', 'textarea', 400]]) {
        const label = el('label');
        const text = el('span');
        const field = el(type === 'textarea' ? 'textarea' : 'input');
        if (type !== 'textarea')
            field.type = type;
        field.maxLength = max;
        field.required = key !== 'phone';
        field.autocomplete = key === 'message' ? 'off' : key === 'phone' ? 'tel' : key;
        label.append(text, field);
        leadForm.append(label);
        leadFields[key] = field;
        leadLabels.push(text);
    }
    const leadConsent = el('input');
    leadConsent.type = 'checkbox';
    leadConsent.required = true;
    const consentLabel = el('label', '', 'cpfree-lead-consent');
    const consentText = el('span');
    consentLabel.append(leadConsent, consentText);
    const leadSend = el('button');
    leadSend.type = 'submit';
    const leadStatus = el('p', '', 'cpfree-lead-status');
    leadStatus.setAttribute('role', 'status');
    leadForm.append(consentLabel, leadSend);
    leadBox.append(leadSummary, leadForm, leadStatus);
    function leadLanguage() { const w = leadWords[lang] || leadWords.en; leadSummary.textContent = w[0]; leadLabels.forEach((n, i) => n.textContent = w[i + 1]); consentText.textContent = w[5]; leadSend.textContent = w[6]; }
    function leadReset() { leadTicket = ''; leadSent = false; leadForm.reset(); leadForm.hidden = false; leadBox.hidden = true; leadBox.open = false; leadStatus.textContent = ''; }
    leadForm.addEventListener('submit', async (e) => { e.preventDefault(); if (leadBusy || busy || leadSent || !leadTicket || !leadConsent.checked)
        return; const w = leadWords[lang] || leadWords.en; leadBusy = true; leadSend.disabled = true; newChat.disabled = true; send.disabled = true; leadStatus.textContent = ''; try {
        const payload = {
            session,
            ticket: leadTicket,
            consent: true
        };
        for (const [k, v] of Object.entries(leadFields))
            payload[k] = v.value.trim();
        const r = await fetch(CPChatbotFree.leadEndpoint, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'X-CP-Free': '1' },
            body: JSON.stringify(payload)
        });
        const d = await r.json();
        if (d.ok || d.error === 'lead_already_sent') {
            leadSent = true;
            leadForm.reset();
            leadForm.hidden = true;
            leadStatus.textContent = d.ok ? w[7] : w[9];
        }
        else
            leadStatus.textContent = d.error === 'lead_limit' ? w[10] : d.error === 'lead_ticket_required' ? w[11] : w[8];
    }
    catch {
        leadStatus.textContent = w[8];
    }
    finally {
        leadBusy = false;
        leadSend.disabled = false;
        newChat.disabled = false;
        send.disabled = false;
    } });
    // Only server-issued same-origin HTTPS links are interactive; no HTML injection.
    function cp110RenderCards(parent, cards, origin, language) {
        if (!Array.isArray(cards) || !origin)
            return;
        const labels = {
            en: 'View page',
            ro: 'Vezi pagina',
            ru: 'Открыть страницу',
            de: 'Seite ansehen',
            fr: 'Voir la page',
            es: 'Ver página',
            it: 'Vedi pagina',
            pt: 'Ver página',
            nl: 'Bekijk pagina',
            pl: 'Zobacz stronę'
        };
        const safe = (raw, image = false) => { try {
            if (typeof raw !== 'string')
                return null;
            const u = new URL(raw);
            if (u.protocol !== 'https:' || u.origin !== origin || u.username || u.password || u.search || u.hash)
                return null;
            if (image && !/\.(jpe?g|png|webp|avif|gif)$/i.test(u.pathname))
                return null;
            return u.href;
        }
        catch {
            return null;
        } };
        const seen = new Set();
        for (const c of cards.slice(0, 3)) {
            if (!c || typeof c.title !== 'string')
                continue;
            const url = safe(c.url);
            if (!url || seen.has(url))
                continue;
            seen.add(url);
            const card = document.createElement('a');
            card.className = 'cp110-card';
            card.href = url;
            card.target = '_blank';
            card.rel = 'noopener noreferrer';
            if (CPChatbotFree.analyticsEndpoint && typeof c.analytics_ticket === 'string' && c.analytics_ticket.length <= 220)
                card.addEventListener('click', () => { fetch(CPChatbotFree.analyticsEndpoint, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: { 'Content-Type': 'application/json', 'X-CP-Free': '1' },
                    body: JSON.stringify({ ticket: c.analytics_ticket }),
                    keepalive: true
                }).catch(() => { }); });
            const imgUrl = safe(c.image, true);
            if (imgUrl) {
                const img = document.createElement('img');
                img.src = imgUrl;
                img.alt = '';
                img.loading = 'lazy';
                img.referrerPolicy = 'no-referrer';
                img.addEventListener('error', () => img.remove());
                card.append(img);
            }
            const name = document.createElement('strong');
            name.textContent = c.title.slice(0, 115);
            card.append(name);
            if (typeof c.description === 'string' && c.description) {
                const d = document.createElement('span');
                d.textContent = c.description.slice(0, 220);
                card.append(d);
            }
            if (typeof c.price === 'string' && /^\d{1,9}(\.\d{1,4})?$/.test(c.price) && typeof c.currency === 'string' && /^[A-Z]{3}$/.test(c.currency)) {
                const price = document.createElement('strong');
                price.textContent = c.price + ' ' + c.currency;
                card.append(price);
            }
            const action = document.createElement('span');
            action.className = 'cp110-action';
            action.textContent = labels[language] || labels.en;
            card.append(action);
            parent.append(card);
        }
    }
    function cp109Reply(node, text, cards = []) {
        node.replaceChildren();
        const safe = raw => { try {
            const u = new URL(raw);
            return u.protocol === 'https:' && u.origin === location.origin && !u.username && !u.password && !u.search && !u.hash ? u.href : null;
        }
        catch {
            return null;
        } };
        const cardUrls = new Set((Array.isArray(cards) ? cards : []).slice(0, 3).filter(c => c && typeof c.title === 'string').map(c => safe(c.url)).filter(Boolean));
        function inline(parent, line) { const re = /(\*\*[^*\n]{1,160}\*\*|https:\/\/[^\s<>"']+)/g; let at = 0, m; while ((m = re.exec(line))) {
            parent.append(document.createTextNode(line.slice(at, m.index)));
            const token = m[0];
            if (token.startsWith('**'))
                parent.append(el('strong', token.slice(2, -2)));
            else {
                const raw = token.replace(/[.,;!?]+$/u, ''), url = safe(raw);
                if (url) {
                    const a = el('a', raw, 'cpfree-page-link');
                    a.href = url;
                    a.target = '_blank';
                    a.rel = 'noopener noreferrer';
                    parent.append(a, document.createTextNode(token.slice(raw.length)));
                }
                else
                    parent.append(document.createTextNode(token));
            }
            at = m.index + token.length;
        } parent.append(document.createTextNode(line.slice(at))); }
        let list = null;
        for (const raw of String(text).split(/\r?\n/)) {
            const line = raw.trim();
            if (!line) {
                list = null;
                continue;
            }
            if (cardUrls.has(safe(line))) {
                list = null;
                continue;
            }
            const bullet = line.match(/^[-*•]\s+(.+)$/);
            if (bullet) {
                if (!list) {
                    list = el('ul');
                    node.append(list);
                }
                const li = el('li');
                inline(li, bullet[1]);
                list.append(li);
            }
            else {
                list = null;
                const p = el('div', '', 'cpfree-paragraph');
                inline(p, line);
                node.append(p);
            }
        }
    }
    const questionCopy = {
        "en": {
            "label": "Suggested questions",
            "services": "What services do you offer?",
            "menu": "What’s on the menu?",
            "products": "What products do you offer?",
            "prices": "Where can I find your prices?",
            "contact": "How can I contact you?",
            "about": "Can you tell me about your business?",
            "servicesMore": "Where can I read more about your services?"
        },
        "ro": {
            "label": "Întrebări sugerate",
            "services": "Ce servicii oferiți?",
            "menu": "Ce aveți în meniu?",
            "products": "Ce produse oferiți?",
            "prices": "Unde găsesc prețurile?",
            "contact": "Cum vă pot contacta?",
            "about": "Ce îmi puteți spune despre afacerea voastră?",
            "servicesMore": "Unde pot citi mai multe despre servicii?"
        },
        "ru": {
            "label": "Предлагаемые вопросы",
            "services": "Какие услуги вы предлагаете?",
            "menu": "Что у вас в меню?",
            "products": "Какие товары вы предлагаете?",
            "prices": "Где посмотреть цены?",
            "contact": "Как с вами связаться?",
            "about": "Расскажите подробнее о вашей компании.",
            "servicesMore": "Где узнать подробнее об услугах?"
        },
        "de": {
            "label": "Vorgeschlagene Fragen",
            "services": "Welche Leistungen bieten Sie an?",
            "menu": "Was steht auf der Speisekarte?",
            "products": "Welche Produkte bieten Sie an?",
            "prices": "Wo finde ich Ihre Preise?",
            "contact": "Wie kann ich Sie kontaktieren?",
            "about": "Was sollte ich über Ihr Unternehmen wissen?",
            "servicesMore": "Wo finde ich weitere Informationen zu Ihren Leistungen?"
        },
        "fr": {
            "label": "Questions suggérées",
            "services": "Quels services proposez-vous ?",
            "menu": "Que propose le menu ?",
            "products": "Quels produits proposez-vous ?",
            "prices": "Où trouver vos tarifs ?",
            "contact": "Comment puis-je vous contacter ?",
            "about": "Pouvez-vous me parler de votre entreprise ?",
            "servicesMore": "Où puis-je en savoir plus sur vos services ?"
        },
        "es": {
            "label": "Preguntas sugeridas",
            "services": "¿Qué servicios ofrecen?",
            "menu": "¿Qué hay en el menú?",
            "products": "¿Qué productos ofrecen?",
            "prices": "¿Dónde puedo consultar los precios?",
            "contact": "¿Cómo puedo contactarles?",
            "about": "¿Qué me pueden contar sobre su negocio?",
            "servicesMore": "¿Dónde puedo leer más sobre sus servicios?"
        },
        "it": {
            "label": "Domande suggerite",
            "services": "Quali servizi offrite?",
            "menu": "Cosa c’è nel menù?",
            "products": "Quali prodotti offrite?",
            "prices": "Dove posso trovare i prezzi?",
            "contact": "Come posso contattarvi?",
            "about": "Cosa potete dirmi sulla vostra attività?",
            "servicesMore": "Dove posso trovare maggiori informazioni sui servizi?"
        },
        "pt": {
            "label": "Perguntas sugeridas",
            "services": "Que serviços oferecem?",
            "menu": "O que há no menu?",
            "products": "Que produtos oferecem?",
            "prices": "Onde posso consultar os preços?",
            "contact": "Como posso contactar a empresa?",
            "about": "O que me podem dizer sobre o vosso negócio?",
            "servicesMore": "Onde posso saber mais sobre os serviços?"
        },
        "nl": {
            "label": "Voorgestelde vragen",
            "services": "Welke diensten bieden jullie aan?",
            "menu": "Wat staat er op het menu?",
            "products": "Welke producten bieden jullie aan?",
            "prices": "Waar kan ik de prijzen vinden?",
            "contact": "Hoe kan ik contact opnemen?",
            "about": "Wat kunnen jullie over het bedrijf vertellen?",
            "servicesMore": "Waar lees ik meer over jullie diensten?"
        },
        "pl": {
            "label": "Sugerowane pytania",
            "services": "Jakie usługi oferujecie?",
            "menu": "Co jest w menu?",
            "products": "Jakie produkty oferujecie?",
            "prices": "Gdzie znajdę ceny?",
            "contact": "Jak mogę się z wami skontaktować?",
            "about": "Co możecie powiedzieć o swojej firmie?",
            "servicesMore": "Gdzie mogę dowiedzieć się więcej o usługach?"
        }
    };
    const questions = el('div', '', 'cpfree-questions');
    questions.setAttribute('role', 'group');
    const usedQuestions = new Set();
    let lastQuestion = '';
    const questionTopics = Array.isArray(CPChatbotFree.questionTopics) ? CPChatbotFree.questionTopics : [];
    function suggestionKeys(topics, words, used, last) {
        const available = ['services', 'menu', 'products', 'prices', 'contact', 'about'].filter(key => topics.includes(key));
        const choices = available.length ? [...available] : ['about', 'contact'];
        const matchedService = last === words.services && available.includes('services');
        if (matchedService)
            choices.unshift('servicesMore');
        return choices.filter(key => !used.has(key)).slice(0, 3);
    }
    function renderQuestions() {
        const words = questionCopy[lang] || questionCopy.en;
        questions.setAttribute('aria-label', words.label);
        questions.replaceChildren();
        if (busy) {
            questions.hidden = true;
            return;
        }
        const keys = suggestionKeys(questionTopics, words, usedQuestions, lastQuestion);
        questions.hidden = !keys.length;
        for (const key of keys) {
            const button = el('button', words[key]);
            button.type = 'button';
            button.addEventListener('click', () => {
                if (busy || leadBusy)
                    return;
                input.value = words[key];
                form.requestSubmit();
            });
            questions.append(button);
        }
    }
    function reset() { leadReset(); context = ''; session = Array.from(crypto.getRandomValues(new Uint8Array(16)), x => x.toString(16).padStart(2, '0')).join(''); greeting = el('p', t('hello'), 'cpfree-ai'); log.replaceChildren(greeting); usedQuestions.clear(); lastQuestion = ''; renderQuestions(); }
    function updateLanguage(detected) { lang = select.value === 'auto' ? (typeof detected === 'string' && dict[detected] ? detected : pageLanguage()) : select.value; wrap.lang = lang; toggle.textContent = t('chat'); title.textContent = brand || t('title'); notice.textContent = t('notice'); noticeSummary.textContent = noticeSummaryLabels[lang] || noticeSummaryLabels.en; privacyLink.textContent = (privacyLabels[lang] || privacyLabels.en) + ' / CP ChatBot'; sitePrivacyLink.textContent = (privacyLabels[lang] || privacyLabels.en) + ' / ' + (brand || location.hostname); input.placeholder = t('ask'); input.setAttribute('aria-label', t('ask')); send.textContent = t('send'); newChat.textContent = t('newChat'); select.setAttribute('aria-label', t('language')); select.options[0].textContent = t('auto'); close.setAttribute('aria-label', t('close')); if (greeting)
        greeting.textContent = t('hello'); leadLanguage(); renderQuestions(); }
    select.addEventListener('change', updateLanguage);
    input.addEventListener('input', () => { if (!busy && select.value === 'auto' && input.value.trim().length >= 8) {
        const next = cp105Detect(input.value, lang);
        if (next !== lang)
            updateLanguage(next);
    } });
    reset();
    updateLanguage();
    newChat.onclick = () => { if (!busy && !leadBusy)
        reset(); };
    function open(v) { panel.hidden = !v; toggle.setAttribute('aria-expanded', String(v)); if (v)
        input.focus();
    else
        toggle.focus(); }
    toggle.onclick = () => open(panel.hidden);
    close.onclick = () => open(false);
    panel.addEventListener('keydown', e => { if (e.key === 'Escape')
        open(false); });
    const tools = el('div', '', 'cpfree-tools');
    tools.append(select, newChat);
    const disclosure = el('details', '', 'cpfree-disclosure');
    disclosure.append(noticeSummary, notice, privacyLink, sitePrivacyLink);
    form.append(input, send);
    panel.append(heading, tools, disclosure, log, leadBox, questions, form);
    wrap.append(panel, toggle);
    document.body.append(wrap);
    form.addEventListener('submit', async (e) => { e.preventDefault(); if (busy || leadBusy)
        return; const q = input.value.trim(); if (!q)
        return; if (select.value === 'auto')
        updateLanguage(cp105Detect(q, lang)); if (new TextEncoder().encode(q).length > 600) {
        log.append(el('p', t('short'), 'cpfree-ai'));
        return;
    } busy = true; send.disabled = true; newChat.disabled = true; renderQuestions(); input.value = ''; log.append(el('p', t('you') + ': ' + q, 'cpfree-user')); const reply = el('div', t('thinking'), 'cpfree-ai cpfree-thinking'); reply.setAttribute('aria-busy', 'true'); log.append(reply); log.scrollTop = log.scrollHeight; try {
        const r = await fetch(CPChatbotFree.endpoint, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'X-CP-Free': '1' },
            body: JSON.stringify({
                question: q,
                session,
                language: lang,
                context
            })
        });
        const data = await r.json();
        const code = data.error || '';
        if (data.ok && typeof data.answer === 'string') {
            context = typeof data.context === 'string' && data.context.length <= 12000 ? data.context : '';
        }
        if (data.ok && typeof data.answer === 'string') {
            lastQuestion = q;
            for (const [key, value] of Object.entries(questionCopy[lang] || questionCopy.en)) {
                if (value === q)
                    usedQuestions.add(key);
            }
            cp109Reply(reply, data.answer, data.cards);
            cp110RenderCards(reply, data.cards, location.origin, lang);
            if (!leadSent && CPChatbotFree.leadEndpoint && typeof data.lead_ticket === 'string' && /^\d{10}\.[a-f0-9]{64}$/.test(data.lead_ticket)) {
                leadTicket = data.lead_ticket;
                leadBox.hidden = false;
            }
        }
        else
            reply.textContent = code === 'session_limit' ? t('session') : ['free_request_limit', 'free_conversation_limit', 'platform_limit'].includes(code) ? t('limit') : t('error');
    }
    catch {
        reply.textContent = t('error');
    }
    finally {
        reply.classList.remove('cpfree-thinking');
        reply.removeAttribute('aria-busy');
        busy = false;
        send.disabled = false;
        newChat.disabled = false;
        renderQuestions();
        log.scrollTop = log.scrollHeight;
    } });
})();
