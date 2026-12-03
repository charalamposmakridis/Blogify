function updateClock() {
    // Variable to get the Date
    const now = new Date();

    // Initialize  the Greek zone time
    const timeString = now.toLocaleTimeString('el-GR');

    // Check if 'time' element exists
    const clockElement = document.getElementById('time');
    if (clockElement) {
        clockElement.textContent = timeString;
    }
}

// Update the clock
updateClock();
// Update the clock every 1000 ms (1 second)
setInterval(updateClock, 1000);
