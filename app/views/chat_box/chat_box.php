<style>
#chat-box {
    display: flex;
    flex-direction: column;
}

.message {
    max-width: 60%;
    padding: 8px 12px;
    margin: 4px;
    border-radius: 12px;
    word-wrap: break-word;
}

.self-msg {
    align-self: flex-end;
    background-color: #dcf8c6;
    text-align: right;
}

.other-msg {
    align-self: flex-start;
    background-color: #f1f0f0;
    text-align: left;
}

.msg-content {
    font-size: 14px;
}
</style>

<?php
session_start();
$sender_id =  $_GET['sender_id'];
$receiver_id = $_GET['receiver_id'] ?? 2;
?>

<div id="chat-box" style="border:1px solid #ccc; height: 300px; overflow-y: auto; padding: 10px;"></div>

<input type="hidden" id="sender_id" value="<?= $sender_id ?>">
<input type="hidden" id="receiver_id" value="<?= $receiver_id ?>">

<input type="text" id="message" placeholder="Nhập tin nhắn..." style="width: 70%;">
<button onclick="sendMessage()">Gửi</button>

<script>
const sender_id = document.getElementById('sender_id').value;
const receiver_id = document.getElementById('receiver_id').value;
const chatBox = document.getElementById('chat-box');

let conn = new WebSocket("ws://localhost:8080");

conn.onopen = function() {
    console.log("WebSocket connected");
};

conn.onmessage = function(e) {
    const data = JSON.parse(e.data);

    if (
        (data.sender_id == sender_id && data.receiver_id == receiver_id) ||
        (data.sender_id == receiver_id && data.receiver_id == sender_id)
    ) {
        const msg = document.createElement("div");

        const who = (data.sender_id == sender_id) ? 'Bạn' : `User ${data.sender_id}`;
        const msgClass = (data.sender_id == sender_id) ? 'self-msg' : 'other-msg';

        msg.className = `message ${msgClass}`;
        msg.innerHTML = `<div class="msg-content"><b>${who}:</b> ${data.content}</div>`;

        chatBox.appendChild(msg);
        chatBox.scrollTop = chatBox.scrollHeight;
    }
};

function sendMessage() {
    const msgInput = document.getElementById("message");
    const content = msgInput.value.trim();
    if (content === '') return;

    const data = {
        sender_id: sender_id,
        receiver_id: receiver_id,
        content: content
    };
    conn.send(JSON.stringify(data));

    const msg = document.createElement("div");
    msg.className = 'message self-msg';
    msg.innerHTML = `<div class="msg-content"><b>Bạn:</b> ${content}</div>`;
    chatBox.appendChild(msg);
    chatBox.scrollTop = chatBox.scrollHeight;

    msgInput.value = '';
}


</script>
