document.addEventListener('DOMContentLoaded', function () {
    const countdownContainers = document.querySelectorAll('.trad-countdown-main');

    countdownContainers.forEach(function (container) {
        const targetDate = new Date(container.getAttribute('data-target-date')).getTime();
        const messageWhenDone = container.getAttribute('data-message-when-done');

        // Create a new <p> element for the message
        const messageP = document.createElement('p');
        messageP.className = 'trad-countdown-over-message';
        messageP.style.display = 'none'; // Hide it initially
        messageP.textContent = messageWhenDone;
        container.appendChild(messageP); // Add it to the container

        const countdownInterval = setInterval(function () {
            const now = new Date().getTime();
            const timeLeft = targetDate - now;

            const months = Math.floor(timeLeft / (1000 * 60 * 60 * 24 * 30));
            const days = Math.floor((timeLeft % (1000 * 60 * 60 * 24 * 30)) / (1000 * 60 * 60 * 24));
            const hours = Math.floor((timeLeft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);

            container.querySelector('.trad-months').innerHTML = months < 10 ? '0' + months : months;
            container.querySelector('.trad-days').innerHTML = days < 10 ? '0' + days : days;
            container.querySelector('.trad-hours').innerHTML = hours < 10 ? '0' + hours : hours;
            container.querySelector('.trad-minutes').innerHTML = minutes < 10 ? '0' + minutes : minutes;
            container.querySelector('.trad-seconds').innerHTML = seconds < 10 ? '0' + seconds : seconds;

            if (timeLeft < 0) {
                clearInterval(countdownInterval);
                container.querySelector('.trad-countdown').style.display = 'none'; // Hide the countdown
                messageP.style.display = 'block'; // Show the message
               
                const timerMessage = document.getElementById("trad-timer-closed"); 
                messageP.style.padding = timerMessage.style.padding;
                messageP.style.borderRadius = timerMessage.style.borderRadius;

            }
        }, 1000);
    });
});
