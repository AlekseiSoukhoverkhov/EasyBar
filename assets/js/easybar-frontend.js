/**
 * Main frontend script for EasyBar.
 * Handles countdown timer logic.
 * NOTE: Switched to pure JavaScript for better performance and to handle duplicated content in scroll mode.
 */
document.addEventListener('DOMContentLoaded', function() {

    // Check if the data object exists and countdown is enabled
    if (typeof easybarData === 'undefined' || !easybarData.isCountdownEnabled) {
        return;
    }

    var data = easybarData; // Use 'data' alias for cleaner access
    var endTimeString = data.countdownEndTime;
    var expiredTextHtml = data.expiredTextHtml;

    // Check if the end time data is present
    if (!endTimeString) {
        return;
    }

    // Get all timer elements (will include duplicates in scroll mode: CRITICAL for seamless scrolling)
    var timerElements = document.querySelectorAll('.easybar-timer-digit');

    // The main container and wrapper to hide/modify on expiration
    var wrapper = document.querySelector('.easybar-wrapper');
    var textWrap = document.querySelector('.easybar-text-wrap');

    // CRITICAL: Exit if no timer elements are found
    if (timerElements.length === 0 || !wrapper || !textWrap) {
        return;
    }

    // --- Countdown Logic ---

    // Convert YYYY-MM-DD HH:MM:SS to a Date object (using slashes for cross-browser reliability)
    var endDate = new Date(endTimeString.replace(/-/g, '/'));

    // Function to format time with leading zeros
    var formatTime = function(value) {
        return String(value).padStart(2, '0');
    };

    var interval = setInterval(function() {
        var now = new Date().getTime();
        var distance = endDate.getTime() - now;

        // --- Expiration Check ---
        if (distance < 0) {
            clearInterval(interval);

            if (expiredTextHtml) {
                textWrap.classList.remove('scroll-left', 'scroll-right', 'scroll-alternate');
                textWrap.innerHTML = '<span class="easybar-scroll-content-static easybar-expired-text">' + expiredTextHtml + '</span>';
            } else {
                wrapper.style.display = 'none';
            }
            return;
        }

        // --- Time Calculation ---
        var days = Math.floor(distance / (1000 * 60 * 60 * 24));
        var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        var seconds = Math.floor((distance % (1000 * 60)) / 1000);

        // --- FINAL CORRECTED FORMATTING with i18n and mandatory spaces ---
        var timerOutput = '';

        // 1. Days part
        if (days > 0) {
            // Guarantees space: [Days] [Space] [Unit] [Space]
            timerOutput += days.toString() + ' ' + data.i18n.days + ' ';
        }

        // 2. Hours, Minutes, Seconds part
        // Guarantees spaces: [HH] [Space] [Unit] [Space] [MM] [Space] [Unit] [Space] [SS] [Space] [Unit]
        timerOutput +=
            formatTime(hours) + ' ' + data.i18n.hours + ' ' +
            formatTime(minutes) + ' ' + data.i18n.minutes + ' ' +
            formatTime(seconds) + ' ' + data.i18n.seconds;
        // -------------------------------------------------------------------------------------

        // Update all timer elements
        timerElements.forEach(function(el) {
            el.textContent = timerOutput;
        });

    }, 1000);
});