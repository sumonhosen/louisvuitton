/*
Template Name: Velzon - Admin & Dashboard Template
Author: Themesbrand
Website: https://Themesbrand.com/
Contact: Themesbrand@gmail.com
File: Chat init js
*/

(function () {

    var currentChatId = "users-chat";

    scrollToBottom(currentChatId);

    // // Scroll to Bottom
    
    function scrollToBottom(id) {

        setTimeout(function () {
            var simpleBar = (document.getElementById(id).querySelector("#chat-conversation .simplebar-content-wrapper")) ?
                document.getElementById(id).querySelector("#chat-conversation .simplebar-content-wrapper") : ''

            var offsetHeight = document.getElementsByClassName("chat-conversation-list")[0] ?
                document.getElementById(id).getElementsByClassName("chat-conversation-list")[0].scrollHeight - window.innerHeight + 335 : 0;
            if (offsetHeight)
                simpleBar.scrollTo({
                    top: offsetHeight,
                    behavior: "smooth"
                });
        }, 100);
    }

    //chat form

    var chatForm = document.querySelector("#chatinput-form");

    var chatInput = document.querySelector("#chat-input");
    var chatInputfeedback = document.querySelector(".chat-input-feedback");
    
    var  _chatbotURL='http://127.0.0.1:8000';

    function currentTime() {
        var ampm = new Date().getHours() >= 12 ? "pm" : "am";
        var hour =
            new Date().getHours() > 12 ?
                new Date().getHours() % 12 :
                new Date().getHours();
        var minute =
            new Date().getMinutes() < 10 ?
                "0" + new Date().getMinutes() :
                new Date().getMinutes();
        if (hour < 10) {
            return "0" + hour + ":" + minute + " " + ampm;
        } else {
            return hour + ":" + minute + " " + ampm;
        }
    }
    setInterval(currentTime, 1000);

    var messageIds = 0;
	
    if (chatForm) {
      
        chatForm.addEventListener("submit", function (e) {
            e.preventDefault();
    
            var chatInputValue = chatInput.value.trim();
       
    
            if (chatInputValue.length === 0) {
                chatInputfeedback.classList.add("show");
                setTimeout(function () {
                    chatInputfeedback.classList.remove("show");
                }, 2000);
            } else {
                getChatList(chatInputValue); // Pass input value to the function
                scrollToBottom(currentChatId || currentChatReplyId);
            }
    
            chatInput.value = "";
    
            // Close reply textarea
            document.getElementById("close_toggle").click();
        });
    }
    
    // Append New Message
    var itemList = document.querySelector(".chat-conversation-list");
    
    var getChatList = function (chatItems) {
        messageIds++;
    
        itemList.innerHTML +=  `<li class="chat-list right" id="${messageIds}">
                                    <div class="conversation-list">
                                        <div class="user-chat-content">
                                            <div class="ctext-wrap">
                                                <div class="ctext-wrap-content" id="${messageIds}">
                                                    <p class="mb-0 ctext-content">${chatItems}</p>
                                                </div> 
                                            </div>
                                            <div class="conversation-name">
                                                <small class="text-muted time">${currentTime()}</small>
                                                <span class="text-success check-message-icon"><i class="bx bx-check-double"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <div class="chatLoader">
                                    <img src="chat/typingloader.svg"  width="25%" alt="" class="img-fluid" />
                                </div>`;
            
        setTimeout(() => {
            itemList.scrollTop = itemList.scrollHeight;
        }, 50);
    
        _getChatBotResponse(chatItems);
    };
    
    async function _getChatBotResponse(message) {

    
        __blockChatbot = true;
    
        const postData = {
            'message': message,
        }
    
        let response;
      
        response = await fetch(_chatbotURL + '/api/chatbot/chat', {
            method: 'POST',
            body: JSON.stringify(postData),
            headers: {
                'Content-Type': 'application/json',
            },
        });

        if (!response.ok) {
            const responseData = await response.json();
            let errMsg = "";
            if (responseData && responseData.msg) {
                throw new Error(responseData.msg);
            } else {
                throw new Error("Something went wrong, please try later.");
            }
        }
        document.querySelector('.chatLoader').remove();
        
        const reader = response.body.getReader();
        const textDecoder = new TextDecoder();
        appendChatResponse();

        var ctextContentElement = document.querySelectorAll('.ctext-content');

        let editor = document.querySelector('.typewriter');

        let markedText = "";

        while (true) {

            const {value,done} = await reader.read();


            if (done) {

                ctextContentElement.forEach(element => element.classList.remove('typewriter'));
       
                break;
            }

            const resultString = textDecoder.decode(value);
            itemList.scrollIntoView({ behavior: "smooth", block: "end" });
            markedText += resultString;
            
            editor.innerHTML = markedText;

        
        }
   
        __blockChatbot = false;

    }

    function appendChatResponse() {


        itemList.innerHTML += `<li class="chat-list left">
                                    <div class="conversation-list">
                                        <div class="chat-avatar">
                                            <img src="build/images/users/avatar-2.jpg" alt="">
                                        </div>
                                        <div class="user-chat-content">
                                            <div class="ctext-wrap">
                                                <div class="ctext-wrap-content">
                                                    <p class="ctext-content typewriter mb-0"></p>
                                                </div>
                                            </div>
                                            <div class="conversation-name">
                                                <span class="d-none name">Lisa Parker</span>
                                                <small class="text-muted time">${currentTime()}</small>
                                                <span class="text-success check-message-icon">
                                                    <i class="bx bx-check-double"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </li>`;

                        var leftitemList = itemList.lastElementChild;

               
                        setTimeout(() => {
                            leftitemList.scrollTop = leftitemList.scrollHeight;
                        }, 50);
               
    }
    

    

})();

// chat-conversation
var scrollEl = new SimpleBar(document.getElementById('chat-conversation'));

scrollEl.getScrollElement().scrollTop = document.getElementById("users-conversation").scrollHeight;