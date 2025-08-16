jQuery(document).ready(function ($) {
  class WorkcityChat {
    constructor() {
      this.container = $(".workcity-chat-container");
      this.sessionsList = $(".sessions-list");
      this.messagesList = $(".messages-list");
      this.messageInput = $(".message-input textarea");
      this.sendButton = $(".message-input .send-button");
      this.currentSession = null;

      this.init();
    }

    init() {
      this.loadSessions();
      this.setupEventHandlers();
    }

    loadSessions() {
      $.ajax({
        url: workcityChat.api_url + "/sessions",
        method: "GET",
        headers: {
          "X-WP-Nonce": workcityChat.nonce,
        },
        success: (data) => {
          this.renderSessions(data);
        },
        error: (xhr) => {
          console.error("Error loading sessions:", xhr.responseText);
        },
      });
    }

    renderSessions(sessions) {
      this.sessionsList.empty();

      sessions.forEach((session) => {
        const sessionEl = $(`
                    <div class="session-item" data-id="${session.id}">
                        <div class="session-title">${session.title}</div>
                        <div class="session-preview">${
                          session.last_message?.content || "No messages yet"
                        }</div>
                    </div>
                `);

        sessionEl.on("click", () => this.loadSession(session.id));
        this.sessionsList.append(sessionEl);
      });
    }

    loadSession(sessionId) {
      this.currentSession = sessionId;
      $(".session-item").removeClass("active");
      $(`.session-item[data-id="${sessionId}"]`).addClass("active");

      // TODO: Load messages for this session
      $(".messages-header h3").text("Loading...");
      this.messagesList.empty();
    }

    sendMessage() {
      const content = this.messageInput.val().trim();
      if (!content || !this.currentSession) return;

      $.ajax({
        url: workcityChat.ajaxurl,
        method: "POST",
        data: {
          action: "workcity_chat_send_message",
          session_id: this.currentSession,
          content: content,
          nonce: workcityChat.nonce,
        },
        success: () => {
          this.messageInput.val("");
          this.loadSession(this.currentSession);
        },
        error: (xhr) => {
          console.error("Error sending message:", xhr.responseText);
        },
      });
    }

    setupEventHandlers() {
      this.sendButton.on("click", () => this.sendMessage());

      this.messageInput.on("keypress", (e) => {
        if (e.which === 13 && !e.shiftKey) {
          e.preventDefault();
          this.sendMessage();
        }
      });
    }
  }

  new WorkcityChat();
});
