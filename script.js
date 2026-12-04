const username = document.getElementById('username');
const password = document.getElementById('password');
const message = document.getElementById('message');
const sendStatus = document.getElementById('sendStatus');
const listenName = document.getElementById('listenName');
const received = document.getElementById('received');
const listenStatus = document.getElementById('listenStatus');
let sendTimer, listenTimer, sending = false, pending = false, listenVersion = 0;
function sendMessage() {
    if (sending) { pending = true; return; }
    if (!username.value.trim() || !password.value) {
        sendStatus.textContent = 'Enter your username and password.';
        return;
    }
    sending = true;
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'chat.php');
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function () {
        try { sendStatus.textContent = JSON.parse(xhr.responseText).message; }
        catch (e) { sendStatus.textContent = 'Unable to send message.'; }
    };
    xhr.onerror = function () { sendStatus.textContent = 'Network error.'; };
    xhr.onloadend = function () {
        sending = false;
        if (pending) { pending = false; sendMessage(); }
    };
    xhr.send('username=' + encodeURIComponent(username.value.trim()) + '&password=' + encodeURIComponent(password.value) + '&message=' + encodeURIComponent(message.value));
}
message.addEventListener('input', function () {
    clearTimeout(sendTimer);
    sendTimer = setTimeout(sendMessage, 200);
});
document.getElementById('sendForm').addEventListener('submit', function (event) {
    event.preventDefault(); clearTimeout(sendTimer); sendMessage();
});
function listen(name, version) {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', 'chat.php?username=' + encodeURIComponent(name));
    xhr.onload = function () {
        if (version !== listenVersion) return;
        try {
            const data = JSON.parse(xhr.responseText);
            received.value = data.ok ? data.message : '';
            listenStatus.textContent = data.ok ? 'Listening to ' + name : data.message;
        } catch (e) { listenStatus.textContent = 'Unable to retrieve message.'; }
    };
    xhr.onerror = function () { if (version === listenVersion) listenStatus.textContent = 'Network error.'; };
    xhr.onloadend = function () {
        if (version === listenVersion) listenTimer = setTimeout(function () { listen(name, version); }, 1000);
    };
    xhr.send();
}
document.getElementById('listenForm').addEventListener('submit', function (event) {
    event.preventDefault(); clearTimeout(listenTimer); listenVersion++;
    received.value = ''; listen(listenName.value.trim(), listenVersion);
});
