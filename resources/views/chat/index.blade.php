@extends('layouts.app')

@section('title', 'Chat — BuildHome BD')

@section('content')
<section class="chat-page min-h-screen">
  <div class="max-w-7xl mx-auto px-4">
    <!-- Header -->
    <header class="chat-header border-b border-slate-200/50 backdrop-blur-lg bg-slate-950/80 fixed top-0 left-0 right-0 z-50">
      <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-civil-blue-600 to-civil-blue-500 flex items-center justify-center">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2 16l2-2m8-8l2-2m8 2l2-2m-6-8l-2-2m6 8l2 2m2-8l2-2m2 8l2 2"/>
            </svg>
          </div>
          <div>
            <h2 class="font-bold text-xl text-slate-100">Civil Connect</h2>
            <p class="text-slate-400 text-sm">Talk with our civil engineering team</p>
          </div>
        </div>
        <button id="close-chat" class="p-2 rounded-lg hover:bg-civil-800 transition-colors" aria-label="Close chat">
          <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>
    </header>

    <!-- Chat Main Area -->
    <main class="chat-main flex-1 overflow-y-auto pb-6">
      {{-- System messages --}}
      @if(session('system_message'))
      <div class="max-w-2xl mx-auto p-4 rounded-lg bg-slate-800 text-slate-300 mb-4 animate-in fade-in-0 fade-in-slow transform-translate-y-0">
        <p class="text-slate-300">{{ session('system_message') }}</p>
      </div>
      @endif

      <!-- Messages Container -->
      <div class="messages-container space-y-4 bg-civil-50" id="messagesContainer">
        {{-- Messages will be rendered here --}}
      </div>
    </main>

    <!-- Chat Input -->
    <div class="chat-input border-t border-slate-200/50 backdrop-blur-lg bg-slate-950/80 fixed bottom-0 left-0 right-0 z-50">
      <div class="max-w-7xl mx-auto px-4 py-3 flex gap-3">
        <form id="chatForm" class="flex-1 space-x-2">
          <div class="w-full rounded-lg bg-slate-800 border border-slate-300/50 focus-within:ring-2 focus-within:ring-brand-500 focus-within:border-transparent">
            <textarea
              id="messageInput"
              name="message"
              rows="1"
              placeholder="Type your message..."
              class="w-full px-4 py-2 rounded-lg bg-transparent outline-none focus:bg-slate-800 resize-none text-slate-100"
              maxlength="500"
            ></textarea>
          </div>
          <button type="submit"
            class="px-6 py-2.5 rounded-lg bg-gradient-to-r from-civil-600 to-civil-500 text-white font-medium hover:opacity-90 transition-opacity flex items-center gap-2"
            disabled>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16l-4-4 4-4m7 4h3m4 4v3m-3-3v12a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h"></path>
            </svg>
            Send
          </button>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- Assign Civil Representative Modal -->
<div id="assignRepModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60">
  <div class="bg-civil-950 rounded-xl p-6 max-w-md w-full border border-civil-300/50">
    <h3 class="text-2xl font-bold text-slate-100 mb-4">Assign Civil Representative</h3>
    <p class="text-slate-400 mb-6">Select a civil engineer to handle your project</p>

    <div class="space-y-3" id="civilRepsList">
      <!-- Options will be populated by JavaScript -->
    </div>

    <div class="mt-6 flex justify-end gap-3">
      <button class="px-4 py-2 rounded-lg bg-civil-600/50 text-civil-300 hover:bg-civil-600 cancel-btn">Cancel</button>
      <button id="assignRepBtn" class="px-4 py-2 rounded-lg bg-civil-600 hover:bg-civil-700 text-white font-medium">Assign</button>
    </div>
  </div>
</div>
@endsection

<script>
document.addEventListener('alpine:init', () => {
  Alpine.data('chat', () => ({
    messages: [],
    input: '',
    loading: false,
    currentProject: null,

    init() {
      this.currentProject = <?= json_encode($project?->id) ?>;
      this.loadMessages();
      this.setupEventListeners();

      // Check for system message
      if ('@env(APP_DEBUG)' === 'true') {
        console.log('Chat initialized with project:', this.currentProject);
      }
    },

    loadMessages() {
      if (!this.currentProject) return;

      this.loading = true;
      fetch('/chat/messages/' + this.currentProject)
        .then(response => response.json())
        .then(data => {
          this.messages = data.messages || [];
          this.scrollToBottom();
        })
        .finally(() => this.loading = false);
    },

    async sendMessage() {
      const message = this.input.trim();
      if (!message || this.loading) return;

      this.loading = true;
      this.input = '';

      const formData = new FormData();
      formData.append('message', message);
      formData.append('project_id', this.currentProject);

      try {
        const response = await fetch('/chat/send', {
          method: 'POST',
          body: formData,
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          }
        });

        const result = await response.json();

        if (result.success) {
          this.messages.push({
            id: Date.now(),
            name: '<?= Auth::user()?->name ?? "User" ?>',
            role: 'user',
            message: message,
            created_at: new Date().toLocaleString(),
            avatar: '<?= Auth::user()?->avatar ?? "U" ?>'
          });
          this.input = '';
          this.scrollToBottom();
        }
      } finally {
        this.loading = false;
      }
    },

    scrollToBottom() {
      const container = document.getElementById('messagesContainer');
      if (container) {
        container.scrollTo({
          top: container.scrollHeight,
          behavior: 'smooth'
        });
      }
    },

    setupEventListeners() {
      const form = document.getElementById('chatForm');
      const input = document.getElementById('messageInput');
      const sendBtn = form.querySelector('button');

      if (form) {
        form.addEventListener('submit', (e) => {
          e.preventDefault();
          this.sendMessage();
        });
      }

      if (input) {
        input.addEventListener('input', (e) => {
          sendBtn.disabled = !e.target.value.trim();
        });
      }
    }
  }));

  // Close chat button
  document.getElementById('close-chat')?.addEventListener('click', () => {
    document.body.classList.remove('chat-open');
  });

  // Modal close
  document.querySelectorAll('.cancel-btn')?.forEach(btn => {
    btn.addEventListener('click', () => {
      document.getElementById('assignRepModal').classList.add('hidden');
    });
  });

  // Close on overlay click
  document.getElementById('assignRepModal')?.addEventListener('click', (e) => {
    if (e.target === e.currentTarget) {
      document.getElementById('assignRepModal').classList.add('hidden');
    }
  });
</script>