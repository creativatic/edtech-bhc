setInterval(() => {
    fetch(PROGRESS_URL, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrf,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            seconds: Math.floor(player.getCurrentTime()),
            position: player.getCurrentTime()
        })
    });
}, 20000);
