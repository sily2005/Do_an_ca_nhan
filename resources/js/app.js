import Alpine from 'alpinejs';

window.Alpine = Alpine;

window.speakJapanese = function (text, rate = 0.95) {
    if (!('speechSynthesis' in window) || !text) {
        return;
    }

    const cleaned = String(text)
        .replace(/\s*\([^)]*\)\s*/g, ' ')
        .replace(/[～〜・]/g, ' ')
        .trim();

    if (!cleaned) {
        return;
    }

    window.speechSynthesis.cancel();

    const utterance = new SpeechSynthesisUtterance(cleaned);
    utterance.lang = 'ja-JP';
    utterance.rate = rate;

    const voices = window.speechSynthesis.getVoices();
    const jaVoice = voices.find((v) => v.lang && v.lang.toLowerCase().startsWith('ja'));
    if (jaVoice) {
        utterance.voice = jaVoice;
    }

    window.speechSynthesis.speak(utterance);
};

window.toggleVocabularyStar = async function (vocabularyId) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const response = await fetch(`/vocabularies/${vocabularyId}/toggle-star`, {
        method: 'POST',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest',
        },
    });

    if (!response.ok) {
        throw new Error('Không thể cập nhật trạng thái đánh dấu sao.');
    }

    const data = await response.json();
    window.dispatchEvent(new CustomEvent('starred-count-updated', {
        detail: { count: data.starred_count },
    }));

    return data;
};

window.shuffleArray = function (items) {
    const cloned = [...items];
    for (let i = cloned.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [cloned[i], cloned[j]] = [cloned[j], cloned[i]];
    }
    return cloned;
};

window.flipFlashcard = function (ctx) {
    if (!ctx || !ctx.currentCard) {
        return;
    }

    ctx.isFlipped = !ctx.isFlipped;

    if (ctx.isFlipped) {
        window.speakJapanese(ctx.currentCard.word || ctx.currentCard.reading);
    }
};

window.toggleFlashcardShuffle = function (ctx) {
    if (!ctx) {
        return;
    }

    ctx.isShuffled = !ctx.isShuffled;
    ctx.cards = ctx.isShuffled
        ? window.shuffleArray(ctx.originalCards)
        : [...ctx.originalCards];
    ctx.cardIndex = 0;
    ctx.isFlipped = false;
};

window.handleFlashcardKeydown = function (event, ctx) {
    if (!ctx || !ctx.cards || ctx.cards.length === 0) {
        return;
    }
    const tag = event.target?.tagName;
    if (['INPUT', 'TEXTAREA', 'SELECT'].includes(tag)) {
        return;
    }
    if (event.code === 'Space') {
        event.preventDefault();
        ctx.flipCard();
    } else if (event.code === 'ArrowLeft') {
        event.preventDefault();
        ctx.prevCard();
    } else if (event.code === 'ArrowRight') {
        event.preventDefault();
        ctx.nextCard();
    }
};

Alpine.start();
