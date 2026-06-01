(function(){
    const meta = document.querySelector('meta[name="session-timeout-minutes"]');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    const minutes = Number(meta?.content || 120);
    let timer;

    function resetTimer(){
        clearTimeout(timer);
        timer = setTimeout(async function(){
            try {
                await fetch('/logout', {method:'POST', headers:{'X-CSRF-TOKEN':csrf, 'Accept':'application/json'}});
            } catch(e) {}
            window.location.href = '/login?inactive=1';
        }, minutes * 60 * 1000);
    }

    ['click','mousemove','keydown','scroll','touchstart'].forEach(evt => document.addEventListener(evt, resetTimer, {passive:true}));
    resetTimer();
})();
