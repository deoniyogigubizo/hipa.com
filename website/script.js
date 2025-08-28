const timerEl = document.getElementById('timer');
let time = 9 * 60 + 59; // example: 10 minutes

setInterval(() => {
  const mins = String(Math.floor(time / 60)).padStart(2, '0');
  const secs = String(time % 60).padStart(2, '0');
  timerEl.textContent = `${mins}:${secs}`;
  time = time > 0 ? time - 1 : 0;
}, 1000);
