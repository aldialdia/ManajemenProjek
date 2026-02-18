{{-- Floating Timer Widget --}}
{{-- This component detects active timers and opens a popup window --}}

@auth
    {{-- Minimized indicator (small dot to reopen popup) --}}
    <div id="floatingTimerDot"
        style="display: none; position: fixed; bottom: 20px; right: 20px; z-index: 9999; cursor: pointer;"
        onclick="openTimerPopup()" title="Timer aktif - klik untuk membuka">
        <div
            style="width: 48px; height: 48px; background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(34, 197, 94, 0.4); animation: dotPulse 2s ease-in-out infinite;">
            <i class="fas fa-stopwatch" style="color: white; font-size: 1.25rem;"></i>
        </div>
    </div>

    <style>
        @keyframes dotPulse {

            0%,
            100% {
                transform: scale(1);
                box-shadow: 0 4px 15px rgba(34, 197, 94, 0.4);
            }

            50% {
                transform: scale(1.05);
                box-shadow: 0 6px 20px rgba(34, 197, 94, 0.6);
            }
        }
    </style>

    <script>
        // Global timer state
        window.floatingTimerData = {
            running: false,
            entryId: null,
            taskId: null,
            taskTitle: null,
            startedAt: null,
            popupWindow: null,
            isInternalNavigation: false
        };

        const popupUrl = '{{ route("time-tracking.popup") }}';

        // Check for active timer on page load
        document.addEventListener('DOMContentLoaded', function () {
            checkGlobalTimerStatus();
            // Check timer status every 30 seconds
            setInterval(checkGlobalTimerStatus, 30000);

            // Track internal link clicks
            setupInternalLinkTracking();
        });

        // Prevent closing main window while timer is running
        window.addEventListener('beforeunload', function (e) {
            // Allow if not running or if it's internal navigation (clicking links within app)
            if (!window.floatingTimerData.running || window.floatingTimerData.isInternalNavigation) {
                window.floatingTimerData.isInternalNavigation = false;
                return;
            }

            const message = 'Time Tracking masih berjalan, yakin ingin keluar?';
            e.preventDefault();
            e.returnValue = message;
            return message;
        });

        // Setup click tracking for internal links
        function setupInternalLinkTracking() {
            document.addEventListener('click', function (e) {
                const link = e.target.closest('a');
                if (link && link.href) {
                    const currentHost = window.location.host;
                    const linkUrl = new URL(link.href, window.location.origin);
                    if (linkUrl.host === currentHost) {
                        window.floatingTimerData.isInternalNavigation = true;
                    }
                }
            });

            document.addEventListener('submit', function (e) {
                window.floatingTimerData.isInternalNavigation = true;
            });
        }

        function checkGlobalTimerStatus() {
            fetch('{{ route("time-tracking.global-status") }}', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.running) {
                        // Store timer data
                        window.floatingTimerData.running = true;
                        window.floatingTimerData.entryId = data.entry_id;
                        window.floatingTimerData.taskId = data.task_id;
                        window.floatingTimerData.taskTitle = data.task_title;
                        window.floatingTimerData.startedAt = new Date(data.started_at);

                        // Show the floating dot indicator
                        showFloatingDot();

                        // Auto-open popup if not already open
                        if (!isPopupOpen()) {
                            openTimerPopup();
                        }
                    } else {
                        window.floatingTimerData.running = false;
                        hideFloatingDot();
                    }
                })
                .catch(error => {
                    console.error('Error checking timer status:', error);
                });
        }

        function isPopupOpen() {
            return window.floatingTimerData.popupWindow &&
                !window.floatingTimerData.popupWindow.closed;
        }

        function openTimerPopup() {
            // If popup is already open, just focus it
            if (isPopupOpen()) {
                window.floatingTimerData.popupWindow.focus();
                return;
            }

            // Calculate popup position (bottom-right of screen)
            const width = 350;
            const height = 380;
            const left = window.screen.width - width - 20;
            const top = window.screen.height - height - 100;

            const features = [
                'width=' + width,
                'height=' + height,
                'left=' + left,
                'top=' + top,
                'resizable=yes',
                'scrollbars=no',
                'status=no',
                'menubar=no',
                'toolbar=no',
                'location=no'
            ].join(',');

            window.floatingTimerData.popupWindow = window.open(popupUrl, 'timerPopup', features);

            // Focus the popup
            if (window.floatingTimerData.popupWindow) {
                window.floatingTimerData.popupWindow.focus();
            }
        }

        function showFloatingDot() {
            const dot = document.getElementById('floatingTimerDot');
            if (dot) {
                dot.style.display = 'block';
            }
        }

        function hideFloatingDot() {
            const dot = document.getElementById('floatingTimerDot');
            if (dot) {
                dot.style.display = 'none';
            }
        }
    </script>
@endauth