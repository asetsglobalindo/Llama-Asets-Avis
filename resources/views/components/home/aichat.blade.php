<!-- AI Chat Widget - Di dalam Hero Section -->
<div class="w-full max-w-6xl mx-auto" x-data="aiChatComponent()">
    <div class="ai-widget bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl shadow-2xl overflow-hidden relative transition-all duration-300 backdrop-blur-sm">
        <!-- Header dengan efek menarik -->
        <div class="relative bg-gradient-to-r from-custom-primary to-[#8dc0ca] text-white overflow-hidden">
            <!-- Background pattern -->
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-br from-white/20 to-transparent"></div>
                <div class="absolute bottom-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-16 translate-x-16"></div>
            </div>
            
            <div class="relative flex items-center justify-between px-6 py-5">
                <div class="flex items-center gap-4">
                    <div class="relative">
                        <div class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center shadow-lg overflow-hidden">
                            <img src="/assets/img/llama.gif" alt="AVIS AI" class="w-full h-full object-cover rounded-full">
                        </div>
                        <!-- Online indicator -->
                        <div class="absolute -top-1 -right-1 w-5 h-5 bg-green-400 rounded-full border-3 border-white animate-pulse"></div>
                        <!-- Pulse ring -->
                        <div class="absolute inset-0 bg-green-400 rounded-full animate-ping opacity-30"></div>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white mb-1">AVIS AI Assistant</h3>
                        <p class="text-sm text-green-200 flex items-center gap-2" x-show="isAuthenticated">
                            <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                            Online & Ready to Help Your Business
                        </p>
                        <p class="text-sm text-yellow-200 flex items-center gap-2" x-show="!isAuthenticated">
                            <span class="w-2 h-2 bg-yellow-400 rounded-full animate-pulse"></span>
                            Login Required to Access AI Features
                        </p>
                    </div>
                </div>
                
                <!-- CTA Button -->
                <div class="flex items-center gap-3">
                    <div class="hidden sm:block text-right">
                        <p class="text-xs text-white/80 mb-1">Ask anything about</p>
                        <p class="text-sm font-medium text-white">Business & Investment</p>
                    </div>
                    <button @click="toggle()" 
                            class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-xl transition-all duration-200 font-medium flex items-center gap-2 backdrop-blur-sm">
                        <span x-text="open ? 'Minimize' : (isAuthenticated ? 'Start Chat' : 'Login to Chat')"></span>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <!-- Chat Interface -->
        <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 max-h-0" x-transition:enter-end="opacity-100 max-h-screen" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 max-h-screen" x-transition:leave-end="opacity-0 max-h-0">
            <!-- Chat Messages -->
            <div class="p-6 space-y-4 max-h-[80vh] overflow-y-auto bg-gradient-to-b from-gray-50 to-white" x-ref="container">
                    <template x-for="(msg, idx) in messages" :key="idx">
                        <div class="flex" :class="msg.role === 'user' ? 'justify-end' : 'justify-start'">
                            <div class="max-w-[85%] text-sm rounded-2xl px-4 py-3 shadow-sm"
                                 :class="msg.role === 'user' ? 'bg-gradient-to-r from-custom-primary to-[#8dc0ca] text-white' : 'bg-white text-gray-800 border border-gray-200'">
                                <template x-if="msg.isStructured">
                                    <div x-html="msg.content" class="ai-structured-content"></div>
                                </template>
                                <template x-if="!msg.isStructured && msg.role !== 'assistant_typing'">
                                    <p x-text="msg.content"></p>
                                </template>
                                <template x-if="msg.role === 'assistant_typing'">
                                    <div class="typing-content">
                                        <p x-text="msg.content" class="whitespace-pre-wrap"></p>
                                        <span class="inline-block w-2 h-4 bg-custom-primary animate-pulse ml-1"></span>
                                    </div>
                                </template>
                                <template x-if="(msg.recommendations || []).length">
                                    <div class="mt-3">
                                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                            <template x-for="(rec, rIdx) in msg.recommendations" :key="rIdx">
                                                <div class="bg-white border border-gray-200 rounded-2xl shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden flex flex-col h-full group hover:-translate-y-1">
                                                    <!-- Image -->
                                                    <div class="w-full h-32 bg-gray-100 flex items-center justify-center">
                                                        <template x-if="rec.image">
                                                            <img :src="rec.image" :alt="rec.title || rec.name" class="w-full h-full object-cover">
                                                        </template>
                                                        <template x-if="!rec.image">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                                            </svg>
                                                        </template>
                                                    </div>
                                                    
                                                    <!-- Content -->
                                                    <div class="p-3 flex flex-col h-full">
                                                        <div class="flex-1">
                                                            <h4 class="text-sm font-semibold text-gray-900 mb-1 overflow-hidden" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;" x-text="rec.title || rec.name"></h4>
                                                            <p class="text-xs text-gray-600 mb-2 overflow-hidden" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical;" x-text="rec.description || ''"></p>
                                                        </div>
                                                        <div class="flex items-center justify-between mt-auto">
                                                            <span class="text-xs font-semibold text-custom-primary" x-text="rec.price || ''"></span>
                                                            <div class="flex items-center gap-2">
                                                                <a href="https://wa.me/6281119499992" target="_blank" class="flex items-center justify-center text-xs hover:opacity-90 transition-all duration-200">
                                                                    <img src="/assets/img/whatsapp1.png" alt="WhatsApp" class="h-6 w-6">
                                                                </a>
                                                                <button @click="navigateToRecommendation(rec)" class="text-xs bg-gradient-to-r from-custom-primary to-[#8dc0ca] text-white px-3 py-1.5 rounded-lg hover:shadow-md transition-all duration-200 font-medium">
                                                                    View Details
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                    <div x-show="isTyping" class="flex items-center gap-3 text-sm text-gray-600 bg-white border border-gray-200 rounded-2xl px-4 py-3 shadow-sm">
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 bg-custom-primary rounded-full animate-bounce"></div>
                            <div class="w-2 h-2 bg-custom-primary rounded-full animate-bounce" style="animation-delay:150ms"></div>
                            <div class="w-2 h-2 bg-custom-primary rounded-full animate-bounce" style="animation-delay:300ms"></div>
                        </div>
                        <span class="font-medium">AVIS AI is thinking...</span>
                    </div>
            </div>
            
            <!-- Input Area -->
            <div class="border-t border-gray-200 bg-white p-4">
                <div class="flex items-center gap-3">
                    <div class="flex-1 relative">
                        <input type="text" x-model="input" @keydown.enter.prevent="send()" :disabled="loading"
                               class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-custom-primary/30 focus:border-custom-primary transition-all duration-200 bg-gray-50 focus:bg-white"
                               placeholder="Tanya tentang bisnis, lokasi, atau strategi investasi...">
                        <div class="absolute right-3 top-1/2 transform -translate-y-1/2">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                        </div>
                    </div>
                    <button @click="send()" :disabled="loading || !input.trim()"
                            class="bg-gradient-to-r from-custom-primary to-[#8dc0ca] text-white text-sm px-6 py-3 rounded-2xl disabled:opacity-50 disabled:cursor-not-allowed hover:shadow-lg transition-all duration-200 font-medium flex items-center gap-2">
                        <span x-show="!loading">Send</span>
                        <span x-show="loading" class="flex items-center gap-1">
                            <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Sending...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Login Modal -->
    <div x-show="showLoginModal"
         x-cloak
         style="display: none;"
         x-transition:enter="transition ease-out duration-300" 
         x-transition:enter-start="opacity-0" 
         x-transition:enter-end="opacity-100" 
         x-transition:leave="transition ease-in duration-200" 
         x-transition:leave-start="opacity-100" 
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 backdrop-blur-sm"
         @click.self="closeLoginModal()">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 transform transition-all duration-300"
             x-transition:enter="transition ease-out duration-300" 
             x-transition:enter-start="opacity-0 scale-95" 
             x-transition:enter-end="opacity-100 scale-100" 
             x-transition:leave="transition ease-in duration-200" 
             x-transition:leave-start="opacity-100 scale-100" 
             x-transition:leave-end="opacity-0 scale-95">
            
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-custom-primary to-[#8dc0ca] text-white p-6 rounded-t-2xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                            <img src="/assets/img/llama.gif" alt="AVIS AI" class="w-full h-full object-cover rounded-full">
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-white">Login Required</h3>
                            <p class="text-sm text-green-200">Access AVIS AI Assistant</p>
                        </div>
                    </div>
                    <button @click="closeLoginModal()" 
                            class="text-white/80 hover:text-white transition-colors duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Modal Body -->
            <div class="p-6">
                <div class="text-center mb-6">
                    <div class="w-16 h-16 bg-gradient-to-br from-custom-primary to-[#8dc0ca] rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-2">Login to Use AVIS AI</h4>
                    <p class="text-gray-600 mb-6">
                        You need to be logged in to access our AI assistant. Login to get personalized business insights and recommendations.
                    </p>
                </div>
                
                <!-- Action Buttons -->
                <div class="space-y-3">
                    <button @click="redirectToLogin()" 
                            class="w-full bg-gradient-to-r from-custom-primary to-[#8dc0ca] hover:from-custom-primary/90 hover:to-[#8dc0ca]/90 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-200 transform hover:scale-105 shadow-lg">
                        <div class="flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                            </svg>
                            Login to Continue
                        </div>
                    </button>
                    
                    <button @click="closeLoginModal()" 
                            class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-3 px-6 rounded-xl transition-all duration-200">
                        Maybe Later
                    </button>
                </div>
                
                <!-- Additional Info -->
                <div class="mt-6 p-4 bg-blue-50 rounded-xl border border-blue-200">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <p class="text-sm text-blue-800 font-medium mb-1">Why Login?</p>
                            <p class="text-xs text-blue-700">
                                Get personalized recommendations, save your chat history, and access premium AI features.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function aiChatComponent() {
    return {
        open: false, // Default tertutup, user harus klik "Start Chat"
        showNotification: false,
        showLoginModal: false, // Modal tidak muncul otomatis
        isAuthenticated: false,
        userInteracted: false, // Flag untuk memastikan user sudah berinteraksi
        input: '',
        messages: [
            { role: 'assistant', content: 'Halo! 👋 Saya AVIS AI, credible bestie bisnis kamu. Siap bantuin kamu analisis, strategi, dan eksekusi ide bisnismu bareng-bareng 💼✨.\n\nYuk, mulai dari mana dulu nih?' }
        ],
        loading: false,
        isTyping: false,
        init() {
            // Check authentication status saat init
            this.checkAuthStatus();
            // Pastikan modal TIDAK muncul saat page load
            this.showLoginModal = false;
        },
        checkAuthStatus() {
            // Check if user is authenticated by looking for auth indicators
            const userElement = document.querySelector('[data-user-id]');
            // Hanya cek keberadaan data-user-id, bukan CSRF token
            // karena CSRF token selalu ada meskipun user belum login
            this.isAuthenticated = !!userElement;
        },
        toggle() {
            // Set flag bahwa user sudah berinteraksi
            this.userInteracted = true;
            
            // Jika belum login, tampilkan modal login
            if (!this.isAuthenticated) {
                this.showLoginModal = true;
                return;
            }
            // Jika sudah login, toggle chat window
            this.open = !this.open; 
        },
        closeLoginModal() {
            this.showLoginModal = false;
        },
        redirectToLogin() {
            window.location.href = '/login';
        },
        scrollToBottom() { this.$nextTick(() => { const el = this.$refs.container; if (el) el.scrollTop = el.scrollHeight; }); },
        async send() {
            const text = (this.input || '').trim();
            if (!text || this.loading) return;
            
            // Mark bahwa user sudah berinteraksi
            this.userInteracted = true;
            
            this.messages.push({ role: 'user', content: text });
            this.input = '';
            this.loading = true;
            this.scrollToBottom();
            try {
                const url = (window?.location?.origin || '') + '/api/ai/chat';
                const payload = { message: text, context: this.messages.slice(-3) };
                console.log('[AI] POST', url, payload);
                const response = await fetch(url, {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json', 
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    credentials: 'same-origin', // Include cookies for session authentication
                    body: JSON.stringify(payload)
                });
                console.log('[AI] status', response.status);
                if (!response.ok) {
                    const errText = await response.text();
                    console.error('[AI] non-OK response', response.status, errText);
                    
                    // Handle 401 Unauthorized - user needs to login
                    if (response.status === 401) {
                        this.isAuthenticated = false;
                        this.open = false;
                        // Hanya tampilkan modal jika user memang sudah berinteraksi
                        if (this.userInteracted) {
                            this.showLoginModal = true;
                        }
                        this.messages.push({ 
                            role: 'assistant', 
                            content: 'Maaf, Anda perlu login untuk menggunakan AI assistant. Silakan login terlebih dahulu.' 
                        });
                        return;
                    }
                    
                    throw new Error('AI endpoint returned ' + response.status);
                }
                const data = await response.json();
                console.log('[AI] data', data);
                console.log('[AI] raw_message', data?.data?.raw_message);
                console.log('[AI] message', data?.data?.message);
                
                const rawContent = data?.data?.raw_message || 'Maaf, belum ada jawaban.';
                let structuredContent = data?.data?.message || rawContent;
                const recs = data?.data?.recommendations || [];
                
                console.log('[AI] rawContent:', rawContent);
                console.log('[AI] structuredContent before convert:', structuredContent);
                
                // Convert markdown tables to HTML tables if needed
                structuredContent = this.convertMarkdownTablesToHtml(structuredContent);
                
                // Strip markdown untuk typing effect
                const cleanContent = this.stripMarkdown(rawContent);
                
                this.isTyping = true;
                let shown = '';
                const id = setInterval(() => {
                    if (shown.length < cleanContent.length) {
                        shown = cleanContent.slice(0, shown.length + 4);
                        if (this.messages[this.messages.length - 1]?.role === 'assistant_typing') {
                            this.messages[this.messages.length - 1].content = shown;
                        } else {
                            this.messages.push({ role: 'assistant_typing', content: shown });
                        }
                        this.scrollToBottom();
                    } else {
                        clearInterval(id);
                        if (this.messages[this.messages.length - 1]?.role === 'assistant_typing') {
                            this.messages.pop();
                        }
                        this.messages.push({ role: 'assistant', content: structuredContent, recommendations: recs, isStructured: true });
                        this.isTyping = false;
                        this.scrollToBottom();
                    }
                }, 12);
            } catch (e) {
                console.error('[AI] fetch error', e);
                this.messages.push({ role: 'assistant', content: 'Maaf, sedang ada gangguan. Coba lagi sebentar ya.' });
            } finally {
                this.loading = false;
            }
        },
        
        navigateToRecommendation(rec) {
            if (rec.source === 'pms') {
                window.location.href = `/detail-spbu/${rec.id}`;
            } else {
                window.location.href = `/detail-spbu/${rec.id}`;
            }
        },
        
        stripMarkdown(text) {
            if (!text) return '';
            
            let clean = text;
            
            // Remove markdown tables (convert to simple text)
            clean = clean.replace(/\|(.+)\|\n\|[\s\-:|]+\|\n((?:\|.+\|\n?)+)/g, (match, headerRow, bodyRows) => {
                const headers = headerRow.split('|').map(h => h.trim()).filter(h => h);
                const rows = bodyRows.trim().split('\n').map(row => {
                    return row.split('|').map(cell => cell.trim()).filter(cell => cell);
                });
                
                let result = '\n' + headers.join(' | ') + '\n';
                rows.forEach(row => {
                    result += row.join(' | ') + '\n';
                });
                return result;
            });
            
            // Remove headings (##, ###, ####, etc)
            clean = clean.replace(/^#{1,6}\s+/gm, '');
            
            // Remove bold (**text** or __text__)
            clean = clean.replace(/\*\*(.+?)\*\*/g, '$1');
            clean = clean.replace(/__(.+?)__/g, '$1');
            
            // Remove italic (*text* or _text_)
            clean = clean.replace(/\*(.+?)\*/g, '$1');
            clean = clean.replace(/_(.+?)_/g, '$1');
            
            // Remove strikethrough (~~text~~)
            clean = clean.replace(/~~(.+?)~~/g, '$1');
            
            // Remove code blocks (```code```)
            clean = clean.replace(/```[\s\S]*?```/g, '');
            
            // Remove inline code (`code`)
            clean = clean.replace(/`(.+?)`/g, '$1');
            
            // Remove links [text](url)
            clean = clean.replace(/\[([^\]]+)\]\([^\)]+\)/g, '$1');
            
            // Remove images ![alt](url)
            clean = clean.replace(/!\[([^\]]*)\]\([^\)]+\)/g, '$1');
            
            // Remove horizontal rules (---, ___, ***)
            clean = clean.replace(/^[-_*]{3,}$/gm, '');
            
            // Remove blockquotes (> text)
            clean = clean.replace(/^>\s+/gm, '');
            
            // Remove unordered list markers (-, *, +)
            clean = clean.replace(/^[\s]*[-*+]\s+/gm, '');
            
            // Remove ordered list markers (1., 2., etc)
            clean = clean.replace(/^[\s]*\d+\.\s+/gm, '');
            
            // Clean up multiple newlines
            clean = clean.replace(/\n{3,}/g, '\n\n');
            
            // Trim whitespace
            clean = clean.trim();
            
            return clean;
        },
        
        convertMarkdownTablesToHtml(text) {
            if (!text) return '';
            
            // Regex to find markdown tables
            const tableRegex = /\|(.+)\|\n\|[\s\-:|]+\|\n((?:\|.+\|\n?)+)/g;
            
            return text.replace(tableRegex, (match, headerRow, bodyRows) => {
                // Parse header
                const headers = headerRow.split('|').map(h => h.trim()).filter(h => h);
                
                // Parse body rows
                const rows = bodyRows.trim().split('\n').map(row => {
                    return row.split('|').map(cell => cell.trim()).filter(cell => cell);
                });
                
                // Build HTML table
                let html = '<table>';
                
                // Header
                html += '<thead><tr>';
                headers.forEach(header => {
                    html += `<th>${header}</th>`;
                });
                html += '</tr></thead>';
                
                // Body
                html += '<tbody>';
                rows.forEach(row => {
                    html += '<tr>';
                    row.forEach(cell => {
                        html += `<td>${cell}</td>`;
                    });
                    html += '</tr>';
                });
                html += '</tbody>';
                
                html += '</table>';
                
                return html;
            });
        }
    }
}
</script>
@endpush

@push('styles')
<style>
    [x-cloak] { display: none !important; }
    
    .typing-content {
        position: relative;
    }
    
    .typing-content p {
        margin: 0;
        line-height: 1.5;
    }
    
    .typing-content span {
        animation: blink 1s infinite;
    }
    
    @keyframes blink {
        0%, 50% { opacity: 1; }
        51%, 100% { opacity: 0; }
    }
    
    /* AI Widget Styles */
    .ai-widget {
        position: relative;
        z-index: 10;
    }
    
    /* Pulse animation for notification */
    @keyframes pulse-glow {
        0%, 100% { 
            box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.7);
        }
        50% { 
            box-shadow: 0 0 0 10px rgba(59, 130, 246, 0);
        }
    }
    
    .ai-pulse-glow {
        animation: pulse-glow 2s infinite;
    }
    
    /* Smooth transitions */
    .ai-transition {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* Widget hover effects */
    .ai-widget:hover {
        transform: translateY(-2px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    /* Gradient text effect */
    .ai-gradient-text {
        background: linear-gradient(135deg, #3b82f6, #8dc0ca);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    /* AI Structured Response Styles */
    .ai-structured-content {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        line-height: 1.6;
    }
    
    .ai-structured-response {
        max-width: 100%;
    }
    
    /* Clean Markdown Styling */
    .ai-structured-content h1 {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1f2937;
        margin: 1rem 0 0.75rem 0;
        padding-bottom: 0.25rem;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .ai-structured-content h2 {
        font-size: 1.125rem;
        font-weight: 600;
        color: #374151;
        margin: 0.75rem 0 0.5rem 0;
    }
    
    .ai-structured-content h3 {
        font-size: 1rem;
        font-weight: 600;
        color: #4b5563;
        margin: 0.5rem 0 0.25rem 0;
    }
    
    .ai-structured-content p {
        margin: 0.5rem 0;
        color: #6b7280;
        line-height: 1.5;
    }
    
    .ai-structured-content ul {
        margin: 0.5rem 0;
        padding-left: 1.25rem;
    }
    
    .ai-structured-content li {
        margin: 0.25rem 0;
        color: #6b7280;
        line-height: 1.4;
    }
    
    .ai-structured-content strong {
        color: #374151;
        font-weight: 600;
    }
    
    .ai-structured-content em {
        color: #6b7280;
        font-style: italic;
    }
    
    /* Legacy styles for backward compatibility */
    .ai-section-title {
        font-size: 1rem;
        font-weight: 600;
        color: #374151;
        margin: 0 0 0.75rem 0;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e5e7eb;
    }
    
    .ai-subtitle {
        font-size: 0.875rem;
        font-weight: 600;
        color: #4b5563;
        margin: 0 0 0.5rem 0;
    }
    
    .ai-description {
        font-size: 0.875rem;
        color: #6b7280;
        margin: 0 0 0.75rem 0;
        line-height: 1.5;
    }
    
    .ai-analysis-item {
        background: #f9fafb;
        padding: 0.75rem;
        border-radius: 0.5rem;
        margin-bottom: 0.75rem;
        border-left: 3px solid #3b82f6;
    }
    
    .ai-price-range {
        background: #f0f9ff;
        padding: 0.75rem;
        border-radius: 0.5rem;
        margin-bottom: 0.75rem;
        border-left: 3px solid #0ea5e9;
    }
    
    .ai-recommendations-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .ai-recommendation-item {
        background: #fef3c7;
        padding: 0.75rem;
        border-radius: 0.5rem;
        margin-bottom: 0.5rem;
        border-left: 3px solid #f59e0b;
    }
    
    .ai-location {
        font-size: 0.75rem;
        color: #6b7280;
        font-style: italic;
    }
    
    .ai-price {
        font-size: 0.75rem;
        color: #059669;
        font-weight: 600;
    }
    
    .ai-tips-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .ai-tips-list li {
        background: #f0fdf4;
        padding: 0.5rem 0.75rem;
        border-radius: 0.375rem;
        margin-bottom: 0.5rem;
        border-left: 3px solid #10b981;
        font-size: 0.875rem;
        color: #374151;
    }
    
    .ai-tips-list li:before {
        content: "✓ ";
        color: #10b981;
        font-weight: bold;
    }
    
    .ai-main-message {
        margin-bottom: 1rem;
    }
    
    .ai-message-content {
        background: #f3f4f6;
        padding: 0.75rem;
        border-radius: 0.5rem;
        border-left: 3px solid #6b7280;
    }
    
    .ai-analysis-section,
    .ai-recommendations-summary,
    .ai-tips-section {
        margin-bottom: 1rem;
    }
    
    .ai-analysis-content,
    .ai-summary-content,
    .ai-tips-content {
        padding-left: 0.5rem;
    }
    
    /* Table Styles */
    .ai-structured-content table {
        width: 100%;
        border-collapse: collapse;
        margin: 1rem 0;
        background: white;
        border-radius: 0.5rem;
        overflow: hidden;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
    }
    
    .ai-structured-content table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .ai-structured-content table thead th {
        padding: 0.75rem 1rem;
        text-align: left;
        font-size: 0.875rem;
        font-weight: 600;
        color: white;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    .ai-structured-content table tbody tr {
        border-bottom: 1px solid #e5e7eb;
        transition: background-color 0.2s ease;
    }
    
    .ai-structured-content table tbody tr:hover {
        background-color: #f9fafb;
    }
    
    .ai-structured-content table tbody tr:last-child {
        border-bottom: none;
    }
    
    .ai-structured-content table tbody td {
        padding: 0.75rem 1rem;
        font-size: 0.875rem;
        color: #374151;
    }
    
    .ai-structured-content table tbody td:first-child {
        font-weight: 600;
        color: #1f2937;
    }
    
    /* Responsive table */
    @media (max-width: 640px) {
        .ai-structured-content table {
            font-size: 0.75rem;
        }
        
        .ai-structured-content table thead th,
        .ai-structured-content table tbody td {
            padding: 0.5rem;
        }
    }
</style>
@endpush