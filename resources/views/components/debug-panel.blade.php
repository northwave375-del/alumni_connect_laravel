<!-- Debug Panel Component -->
<div id="debug-panel" class="fixed bottom-4 right-4 z-[9999] pointer-events-none">
    <!-- Toggle Button -->
    <button id="debug-toggle" 
            class="bg-red-600 hover:bg-red-700 text-white p-2 sm:p-3 rounded-full shadow-lg transition-all duration-300 pointer-events-auto">
        <i class="fas fa-bug text-sm sm:text-base"></i>
    </button>
    
    <!-- Debug Panel -->
    <div id="debug-content" 
         class="hidden absolute bottom-12 sm:bottom-16 right-0 w-80 sm:w-96 bg-white border border-gray-300 rounded-lg shadow-xl max-h-80 sm:max-h-96 overflow-hidden pointer-events-auto">
        
        <!-- Panel Header -->
        <div class="bg-gray-800 text-white p-3 flex justify-between items-center">
            <h3 class="font-semibold">Debug Panel</h3>
            <div class="flex space-x-2">
                <button id="clear-console" class="text-xs bg-red-600 hover:bg-red-700 px-2 py-1 rounded">
                    Clear
                </button>
                <button id="close-debug" class="text-gray-300 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        
        <!-- Tab Navigation -->
        <div class="flex border-b border-gray-200">
            <button class="debug-tab active flex-1 py-2 px-4 text-sm font-medium text-center border-b-2 border-blue-500 text-blue-600" 
                    data-tab="elements">
                Elements
            </button>
            <button class="debug-tab flex-1 py-2 px-4 text-sm font-medium text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700" 
                    data-tab="console">
                Console
            </button>
            <button class="debug-tab flex-1 py-2 px-4 text-sm font-medium text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700" 
                    data-tab="network">
                Network
            </button>
        </div>
        
        <!-- Tab Content -->
        <div class="p-2 sm:p-4 max-h-48 sm:max-h-64 overflow-y-auto">
            <!-- Elements Tab -->
            <div id="elements-tab" class="debug-content">
                <div class="mb-3">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Element Inspector</label>
                    <div class="text-xs text-gray-500 mb-2">Click on any element to inspect</div>
                    <div id="element-info" class="bg-gray-50 p-2 rounded text-xs font-mono">
                        <div class="text-gray-500">No element selected</div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Page Info</label>
                    <div id="page-info" class="bg-blue-50 p-2 rounded text-xs">
                        <div><strong>URL:</strong> <span id="current-url"></span></div>
                        <div><strong>Title:</strong> <span id="page-title"></span></div>
                        <div><strong>Elements:</strong> <span id="element-count"></span></div>
                        <div><strong>Viewport:</strong> <span id="viewport-size"></span></div>
                        <div><strong>User Agent:</strong> <span id="user-agent"></span></div>
                        <div><strong>Load Time:</strong> <span id="load-time"></span></div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Quick Actions</label>
                    <div class="grid grid-cols-2 gap-1">
                        <button id="highlight-forms" class="text-xs bg-blue-600 hover:bg-blue-700 text-white px-2 py-1 rounded">
                            Forms
                        </button>
                        <button id="highlight-links" class="text-xs bg-green-600 hover:bg-green-700 text-white px-2 py-1 rounded">
                            Links
                        </button>
                        <button id="highlight-images" class="text-xs bg-purple-600 hover:bg-purple-700 text-white px-2 py-1 rounded">
                            Images
                        </button>
                        <button id="highlight-buttons" class="text-xs bg-orange-600 hover:bg-orange-700 text-white px-2 py-1 rounded">
                            Buttons
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Console Tab -->
            <div id="console-tab" class="debug-content hidden">
                <div class="mb-2">
                    <input type="text" id="console-input" 
                           class="w-full text-xs border border-gray-300 rounded px-2 py-1" 
                           placeholder="Execute JavaScript...">
                </div>
                <div id="console-output" class="bg-gray-900 text-green-400 p-2 rounded text-xs font-mono min-h-32 max-h-48 overflow-y-auto">
                    <div class="text-gray-500">Console ready...</div>
                </div>
            </div>
            
            <!-- Network Tab -->
            <div id="network-tab" class="debug-content hidden">
                <div class="mb-2">
                    <button id="clear-network" class="text-xs bg-gray-600 hover:bg-gray-700 text-white px-2 py-1 rounded">
                        Clear Network Log
                    </button>
                </div>
                <div id="network-log" class="bg-gray-50 p-2 rounded text-xs max-h-48 overflow-y-auto">
                    <div class="text-gray-500">Network monitoring active...</div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Debug Panel Styles */
#debug-panel {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}

#debug-panel .debug-tab.active {
    border-bottom-color: #3b82f6;
    color: #3b82f6;
}

.element-highlight {
    outline: 2px solid #ef4444 !important;
    outline-offset: 2px !important;
    background-color: rgba(239, 68, 68, 0.1) !important;
    position: relative !important;
    z-index: 9998 !important;
}

.console-error {
    color: #ef4444;
}

.console-warn {
    color: #f59e0b;
}

.console-info {
    color: #3b82f6;
}

.console-log {
    color: #10b981;
}

/* Responsive adjustments */
@media (max-width: 640px) {
    #debug-panel {
        bottom: 8px;
        right: 8px;
    }
    
    #debug-content {
        width: calc(100vw - 32px) !important;
        max-width: 320px;
        right: -8px;
    }
}

/* Ensure debug panel doesn't interfere with page layout */
#debug-panel * {
    box-sizing: border-box;
}

/* Prevent debug panel from affecting page scrolling */
body:has(#debug-panel) {
    padding-bottom: 0 !important;
    margin-bottom: 0 !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const debugPanel = {
        isOpen: false,
        currentTab: 'elements',
        
        init() {
            this.setupEventListeners();
            this.setupElementInspector();
            this.setupConsoleCapture();
            this.setupNetworkMonitoring();
            this.updatePageInfo();
            this.ensureNonIntrusive();
        },
        
        ensureNonIntrusive() {
            // Ensure debug panel doesn't affect page layout
            const debugPanel = document.getElementById('debug-panel');
            if (debugPanel) {
                debugPanel.style.position = 'fixed';
                debugPanel.style.pointerEvents = 'none';
                
                // Make only interactive elements clickable
                const interactiveElements = debugPanel.querySelectorAll('button, input, select, textarea, a');
                interactiveElements.forEach(el => {
                    el.style.pointerEvents = 'auto';
                });
                
                const debugContent = document.getElementById('debug-content');
                if (debugContent) {
                    debugContent.style.pointerEvents = 'auto';
                }
            }
            
            // Prevent body scroll issues
            document.body.style.paddingBottom = '0';
            document.body.style.marginBottom = '0';
        },
        
        setupEventListeners() {
            // Toggle panel
            document.getElementById('debug-toggle').addEventListener('click', () => {
                this.togglePanel();
            });
            
            // Close panel
            document.getElementById('close-debug').addEventListener('click', () => {
                this.closePanel();
            });
            
            // Tab switching
            document.querySelectorAll('.debug-tab').forEach(tab => {
                tab.addEventListener('click', (e) => {
                    this.switchTab(e.target.dataset.tab);
                });
            });
            
            // Clear console
            document.getElementById('clear-console').addEventListener('click', () => {
                this.clearConsole();
            });
            
            // Console input
            document.getElementById('console-input').addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    this.executeConsoleCommand(e.target.value);
                    e.target.value = '';
                }
            });
            
            // Clear network
            document.getElementById('clear-network').addEventListener('click', () => {
                this.clearNetworkLog();
            });
            
            // Quick action buttons
            document.getElementById('highlight-forms').addEventListener('click', () => {
                this.highlightElements('form, input, textarea, select, button[type="submit"]');
            });
            
            document.getElementById('highlight-links').addEventListener('click', () => {
                this.highlightElements('a[href]');
            });
            
            document.getElementById('highlight-images').addEventListener('click', () => {
                this.highlightElements('img');
            });
            
            document.getElementById('highlight-buttons').addEventListener('click', () => {
                this.highlightElements('button, input[type="button"], input[type="submit"]');
            });
            
            // Handle window resize
            window.addEventListener('resize', () => {
                this.handleResize();
            });
        },
        
        handleResize() {
            // Update viewport info
            if (this.isOpen) {
                this.updatePageInfo();
            }
            
            // Ensure panel stays within viewport on mobile
            const debugContent = document.getElementById('debug-content');
            if (debugContent && !debugContent.classList.contains('hidden')) {
                const rect = debugContent.getBoundingClientRect();
                if (rect.left < 0) {
                    debugContent.style.right = '8px';
                }
            }
        },
        
        togglePanel() {
            const content = document.getElementById('debug-content');
            if (this.isOpen) {
                content.classList.add('hidden');
                this.isOpen = false;
            } else {
                content.classList.remove('hidden');
                this.isOpen = true;
                this.updatePageInfo();
            }
        },
        
        closePanel() {
            document.getElementById('debug-content').classList.add('hidden');
            this.isOpen = false;
            this.cleanup();
        },
        
        cleanup() {
            // Remove all element highlights
            document.querySelectorAll('.element-highlight').forEach(el => {
                el.classList.remove('element-highlight');
            });
        },
        
        switchTab(tabName) {
            // Update tab buttons
            document.querySelectorAll('.debug-tab').forEach(tab => {
                tab.classList.remove('active');
                if (tab.dataset.tab === tabName) {
                    tab.classList.add('active');
                }
            });
            
            // Update tab content
            document.querySelectorAll('.debug-content').forEach(content => {
                content.classList.add('hidden');
            });
            document.getElementById(tabName + '-tab').classList.remove('hidden');
            
            this.currentTab = tabName;
        },
        
        setupElementInspector() {
            document.addEventListener('click', (e) => {
                // Don't interfere with debug panel clicks
                if (e.target.closest('#debug-panel')) return;
                
                if (this.currentTab === 'elements' && this.isOpen) {
                    e.preventDefault();
                    e.stopPropagation();
                    this.inspectElement(e.target);
                }
            }, true);
            
            document.addEventListener('mouseover', (e) => {
                // Don't highlight debug panel elements
                if (e.target.closest('#debug-panel')) return;
                
                if (this.currentTab === 'elements' && this.isOpen) {
                    // Remove existing highlights first
                    document.querySelectorAll('.element-highlight').forEach(el => {
                        el.classList.remove('element-highlight');
                    });
                    e.target.classList.add('element-highlight');
                }
            });
            
            document.addEventListener('mouseout', (e) => {
                if (e.target.closest('#debug-panel')) return;
                
                // Only remove highlight if we're not moving to a child element
                if (!e.relatedTarget || !e.target.contains(e.relatedTarget)) {
                    e.target.classList.remove('element-highlight');
                }
            });
        },
        
        inspectElement(element) {
            const info = document.getElementById('element-info');
            const tagName = element.tagName.toLowerCase();
            const id = element.id ? `#${element.id}` : '';
            const classes = element.className ? `.${element.className.split(' ').join('.')}` : '';
            const text = element.textContent ? element.textContent.substring(0, 50) + '...' : '';
            
            info.innerHTML = `
                <div><strong>Tag:</strong> ${tagName}${id}${classes}</div>
                <div><strong>Text:</strong> ${text}</div>
                <div><strong>Attributes:</strong></div>
                <div class="ml-2">
                    ${Array.from(element.attributes).map(attr => 
                        `<div>${attr.name}: "${attr.value}"</div>`
                    ).join('')}
                </div>
                <div><strong>Position:</strong> ${element.getBoundingClientRect().top.toFixed(0)}px, ${element.getBoundingClientRect().left.toFixed(0)}px</div>
                <div><strong>Size:</strong> ${element.offsetWidth}x${element.offsetHeight}px</div>
            `;
        },
        
        updatePageInfo() {
            document.getElementById('current-url').textContent = window.location.href;
            document.getElementById('page-title').textContent = document.title;
            document.getElementById('element-count').textContent = document.querySelectorAll('*').length;
            document.getElementById('viewport-size').textContent = `${window.innerWidth}x${window.innerHeight}`;
            document.getElementById('user-agent').textContent = navigator.userAgent.split(' ')[0] + '...';
            
            // Calculate load time
            if (performance && performance.timing) {
                const loadTime = performance.timing.loadEventEnd - performance.timing.navigationStart;
                document.getElementById('load-time').textContent = loadTime > 0 ? `${loadTime}ms` : 'Calculating...';
            } else {
                document.getElementById('load-time').textContent = 'N/A';
            }
        },
        
        setupConsoleCapture() {
            const originalLog = console.log;
            const originalError = console.error;
            const originalWarn = console.warn;
            const originalInfo = console.info;
            
            console.log = (...args) => {
                this.addConsoleMessage('log', args);
                originalLog.apply(console, args);
            };
            
            console.error = (...args) => {
                this.addConsoleMessage('error', args);
                originalError.apply(console, args);
            };
            
            console.warn = (...args) => {
                this.addConsoleMessage('warn', args);
                originalWarn.apply(console, args);
            };
            
            console.info = (...args) => {
                this.addConsoleMessage('info', args);
                originalInfo.apply(console, args);
            };
            
            // Capture JavaScript errors
            window.addEventListener('error', (e) => {
                this.addConsoleMessage('error', [`${e.message} at ${e.filename}:${e.lineno}:${e.colno}`]);
            });
            
            // Capture unhandled promise rejections
            window.addEventListener('unhandledrejection', (e) => {
                this.addConsoleMessage('error', [`Unhandled Promise Rejection: ${e.reason}`]);
            });
        },
        
        addConsoleMessage(type, args) {
            const output = document.getElementById('console-output');
            const timestamp = new Date().toLocaleTimeString();
            const message = args.map(arg => 
                typeof arg === 'object' ? JSON.stringify(arg, null, 2) : String(arg)
            ).join(' ');
            
            const messageDiv = document.createElement('div');
            messageDiv.className = `console-${type}`;
            messageDiv.innerHTML = `<span class="text-gray-400">[${timestamp}]</span> ${message}`;
            
            output.appendChild(messageDiv);
            output.scrollTop = output.scrollHeight;
        },
        
        executeConsoleCommand(command) {
            try {
                const result = eval(command);
                this.addConsoleMessage('log', [`> ${command}`, result]);
            } catch (error) {
                this.addConsoleMessage('error', [`> ${command}`, error.message]);
            }
        },
        
        clearConsole() {
            document.getElementById('console-output').innerHTML = '<div class="text-gray-500">Console cleared...</div>';
        },
        
        setupNetworkMonitoring() {
            const originalFetch = window.fetch;
            
            window.fetch = function(...args) {
                const startTime = Date.now();
                const url = args[0];
                
                debugPanel.addNetworkLog('FETCH', url, 'pending');
                
                return originalFetch.apply(this, args)
                    .then(response => {
                        const duration = Date.now() - startTime;
                        debugPanel.addNetworkLog('FETCH', url, response.status, duration);
                        return response;
                    })
                    .catch(error => {
                        const duration = Date.now() - startTime;
                        debugPanel.addNetworkLog('FETCH', url, 'error', duration, error.message);
                        throw error;
                    });
            };
            
            // Monitor XMLHttpRequest
            const originalXHR = window.XMLHttpRequest;
            window.XMLHttpRequest = function() {
                const xhr = new originalXHR();
                const originalOpen = xhr.open;
                const originalSend = xhr.send;
                
                xhr.open = function(method, url) {
                    this._method = method;
                    this._url = url;
                    this._startTime = Date.now();
                    return originalOpen.apply(this, arguments);
                };
                
                xhr.send = function() {
                    debugPanel.addNetworkLog(this._method, this._url, 'pending');
                    
                    this.addEventListener('load', () => {
                        const duration = Date.now() - this._startTime;
                        debugPanel.addNetworkLog(this._method, this._url, this.status, duration);
                    });
                    
                    this.addEventListener('error', () => {
                        const duration = Date.now() - this._startTime;
                        debugPanel.addNetworkLog(this._method, this._url, 'error', duration);
                    });
                    
                    return originalSend.apply(this, arguments);
                };
                
                return xhr;
            };
        },
        
        addNetworkLog(method, url, status, duration, error) {
            const networkLog = document.getElementById('network-log');
            const timestamp = new Date().toLocaleTimeString();
            
            let statusClass = '';
            if (status >= 200 && status < 300) statusClass = 'text-green-600';
            else if (status >= 300 && status < 400) statusClass = 'text-yellow-600';
            else if (status >= 400) statusClass = 'text-red-600';
            else if (status === 'pending') statusClass = 'text-blue-600';
            else if (status === 'error') statusClass = 'text-red-600';
            
            const logEntry = document.createElement('div');
            logEntry.className = 'border-b border-gray-200 py-1';
            logEntry.innerHTML = `
                <div class="flex justify-between items-center">
                    <span class="font-medium">${method?.toUpperCase() || 'GET'}</span>
                    <span class="${statusClass}">${status}</span>
                    ${duration ? `<span class="text-gray-500">${duration}ms</span>` : ''}
                </div>
                <div class="text-gray-600 truncate">${url}</div>
                ${error ? `<div class="text-red-600 text-xs">${error}</div>` : ''}
            `;
            
            networkLog.appendChild(logEntry);
            networkLog.scrollTop = networkLog.scrollHeight;
        },
        
        clearNetworkLog() {
            document.getElementById('network-log').innerHTML = '<div class="text-gray-500">Network monitoring active...</div>';
        },
        
        highlightElements(selector) {
            // Clear previous highlights
            document.querySelectorAll('.element-highlight').forEach(el => {
                el.classList.remove('element-highlight');
            });
            
            // Add highlights to selected elements
            const elements = document.querySelectorAll(selector);
            elements.forEach(el => {
                if (!el.closest('#debug-panel')) {
                    el.classList.add('element-highlight');
                }
            });
            
            // Show count in console
            this.addConsoleMessage('info', [`Found ${elements.length} elements matching "${selector}"`]);
            
            // Auto-remove highlights after 5 seconds
            setTimeout(() => {
                document.querySelectorAll('.element-highlight').forEach(el => {
                    el.classList.remove('element-highlight');
                });
            }, 5000);
        }
    };
    
    // Initialize debug panel
    debugPanel.init();
    
    // Add some test console messages for demonstration
    setTimeout(() => {
        console.log('Debug panel initialized successfully');
        console.info('Element inspector ready - click on elements to inspect them');
        console.warn('This is a warning message example');
    }, 1000);
});
</script>
