<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Timer Aktif</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            user-select: none;
        }

        /* Header */
        .popup-header {
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            color: white;
            padding: 0.875rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: default;
        }

        .popup-header-left {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            background: white;
            border-radius: 50%;
            animation: pulse 1.5s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: 0.5;
                transform: scale(0.8);
            }
        }

        .popup-header-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .popup-header-link {
            color: white;
            opacity: 0.8;
            transition: opacity 0.2s;
            text-decoration: none;
            font-size: 0.8rem;
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.15);
        }

        .popup-header-link:hover {
            opacity: 1;
            background: rgba(255, 255, 255, 0.25);
        }

        /* Body */
        .popup-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1.25rem;
            text-align: center;
        }

        .popup-project {
            font-size: 0.7rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .popup-task {
            font-size: 0.95rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 1.25rem;
            line-height: 1.3;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            max-width: 100%;
        }

        .popup-timer {
            font-size: 3rem;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
            color: #0f172a;
            letter-spacing: 0.02em;
            margin-bottom: 0.5rem;
            font-family: 'Inter', system-ui, sans-serif;
        }

        .popup-started {
            font-size: 0.75rem;
            color: #94a3b8;
            margin-bottom: 1.25rem;
        }

        /* Paused state */
        .popup-paused-badge {
            display: none;
            align-items: center;
            gap: 0.375rem;
            padding: 0.375rem 0.875rem;
            background: #fef3c7;
            color: #92400e;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .popup-paused-badge.visible {
            display: inline-flex;
        }

        /* Footer / Actions */
        .popup-footer {
            padding: 0 1.25rem 1.25rem;
            display: flex;
            gap: 0.5rem;
        }

        .popup-btn {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s;
            font-family: inherit;
        }

        .popup-btn-stop {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        .popup-btn-stop:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(239, 68, 68, 0.4);
        }

        .popup-btn-stop:active {
            transform: translateY(0);
        }

        .popup-btn-task {
            background: #f1f5f9;
            color: #475569;
            flex: 0 0 auto;
            padding: 0.75rem;
            border-radius: 12px;
        }

        .popup-btn-task:hover {
            background: #e2e8f0;
            color: #1e293b;
        }

        /* No timer state */
        .popup-no-timer {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            text-align: center;
            color: #94a3b8;
        }

        .popup-no-timer i {
            font-size: 2.5rem;
            margin-bottom: 0.75rem;
            color: #cbd5e1;
        }

        .popup-no-timer p {
            font-size: 0.9rem;
            font-weight: 500;
        }

        .popup-no-timer .sub {
            font-size: 0.8rem;
            margin-top: 0.5rem;
            color: #cbd5e1;
        }

        /* Loading state */
        .popup-loading {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .spinner {
            width: 32px;
            height: 32px;
            border: 3px solid #e2e8f0;
            border-top-color: #22c55e;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body>
    {{-- Loading State --}}
    <div id="loadingState" class="popup-loading">
        <div class="spinner"></div>
    </div>

    {{-- Timer Active State --}}
    <div id="timerActiveState" style="display: none; flex-direction: column; height: 100vh;">
        <div class="popup-header">
            <div class="popup-header-left">
                <span class="pulse-dot"></span>
                <span class="popup-header-label">Timer Aktif</span>
            </div>
            <a href="#" id="popupTaskLink" class="popup-header-link" title="Buka detail tugas di tab utama"
                onclick="openTaskInParent(event)">
                <i class="fas fa-external-link-alt"></i> Detail
            </a>
        </div>

        <div class="popup-body">
            <div class="popup-project" id="popupProject">-</div>
            <div class="popup-task" id="popupTask">-</div>
            <div class="popup-paused-badge" id="popupPausedBadge">
                <i class="fas fa-pause"></i> Dijeda
            </div>
            <div class="popup-timer" id="popupTimer">00:00:00</div>
            <div class="popup-started" id="popupStarted">Dimulai pukul -</div>
        </div>

        <div class="popup-footer">
            <button type="button" class="popup-btn popup-btn-task" id="popupTaskBtn" title="Lihat detail tugas"
                onclick="openTaskInParent(event)">
                <i class="fas fa-tasks"></i>
            </button>
            <form id="popupStopForm" method="POST" style="flex: 1; display: flex;">
                @csrf
                <button type="submit" class="popup-btn popup-btn-stop" style="flex: 1;">
                    <i class="fas fa-stop"></i> Berhenti
                </button>
            </form>
        </div>
    </div>

    {{-- No Timer State --}}
    <div id="noTimerState" class="popup-no-timer" style="display: none;">
        <i class="fas fa-clock"></i>
        <p>Tidak ada timer aktif</p>
        <p class="sub">Mulai timer dari halaman tugas</p>
    </div>

    <script>
        // Timer state
        let timerData = {
            running: false,
            entryId: null,
            taskId: null,
            startedAt: null,
            intervalId: null,
            checkIntervalId: null
        };

        const globalStatusUrl = '{{ route("time-tracking.global-status") }}';
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        // Initialize
        document.addEventListener('DOMContentLoaded', function () {
            checkTimerStatus();
            // Poll for timer status every 3 seconds
            timerData.checkIntervalId = setInterval(checkTimerStatus, 3000);
        });

        function checkTimerStatus() {
            fetch(globalStatusUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.running) {
                        showTimer(data);
                    } else {
                        showNoTimer();
                    }
                })
                .catch(error => {
                    console.error('Error checking timer:', error);
                });
        }

        function showTimer(data) {
            document.getElementById('loadingState').style.display = 'none';
            document.getElementById('noTimerState').style.display = 'none';
            const activeState = document.getElementById('timerActiveState');
            activeState.style.display = 'flex';

            // Update display
            document.getElementById('popupProject').textContent = data.project_name;
            document.getElementById('popupTask').textContent = data.task_title;

            // Update task link
            const taskLink = document.getElementById('popupTaskLink');
            taskLink.href = '/tasks/' + data.task_id;

            // Update stop form action
            document.getElementById('popupStopForm').action = '/time-tracking/' + data.entry_id + '/stop';

            // Update started time
            const startedAt = new Date(data.started_at);
            document.getElementById('popupStarted').textContent = 'Dimulai pukul ' +
                String(startedAt.getHours()).padStart(2, '0') + ':' +
                String(startedAt.getMinutes()).padStart(2, '0');

            // Store data
            timerData.running = true;
            timerData.entryId = data.entry_id;
            timerData.taskId = data.task_id;
            timerData.startedAt = startedAt;

            // Start display update interval
            if (!timerData.intervalId) {
                updateTimerDisplay();
                timerData.intervalId = setInterval(updateTimerDisplay, 1000);
            }

            // Update window title
            document.title = 'Timer - ' + data.task_title;
        }

        function showNoTimer() {
            document.getElementById('loadingState').style.display = 'none';
            document.getElementById('timerActiveState').style.display = 'none';
            document.getElementById('noTimerState').style.display = 'flex';

            // Clear timer display interval
            if (timerData.intervalId) {
                clearInterval(timerData.intervalId);
                timerData.intervalId = null;
            }

            timerData.running = false;
            document.title = 'Timer - Tidak Aktif';

            // Auto-close popup after 3 seconds if timer was previously running
            if (timerData.entryId) {
                setTimeout(function () {
                    window.close();
                }, 3000);
            }
        }

        function updateTimerDisplay() {
            if (!timerData.startedAt) return;

            const now = new Date();
            let diff = Math.floor((now - timerData.startedAt) / 1000);
            if (diff < 0) diff = 0;

            const hours = Math.floor(diff / 3600);
            const minutes = Math.floor((diff % 3600) / 60);
            const seconds = diff % 60;

            const timeStr =
                String(hours).padStart(2, '0') + ':' +
                String(minutes).padStart(2, '0') + ':' +
                String(seconds).padStart(2, '0');

            document.getElementById('popupTimer').textContent = timeStr;

            // Update window title with time
            document.title = timeStr + ' - Timer';
        }

        function openTaskInParent(event) {
            event.preventDefault();
            const taskLink = document.getElementById('popupTaskLink');
            const url = taskLink.href;

            // Try to focus opener (parent tab) and navigate there
            if (window.opener && !window.opener.closed) {
                // Mark as internal navigation to bypass beforeunload warning
                window.opener.floatingTimerData.isInternalNavigation = true;
                window.opener.location.href = url;
                window.opener.focus();
            } else {
                // If no opener, open in new tab
                window.open(url, '_blank');
            }
        }

        // Handle stop form submission via AJAX to close popup after stop
        document.getElementById('popupStopForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const form = this;
            const btn = form.querySelector('button');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menghentikan...';

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: new FormData(form)
            })
                .then(response => {
                    // Redirect parent window to task detail page
                    const taskUrl = '/tasks/' + timerData.taskId;
                    if (window.opener && !window.opener.closed) {
                        try {
                            // Mark as internal navigation to bypass beforeunload warning
                            window.opener.floatingTimerData.isInternalNavigation = true;
                            window.opener.location.href = taskUrl;
                        } catch (e) {
                            window.open(taskUrl, '_blank');
                        }
                    } else {
                        window.open(taskUrl, '_blank');
                    }

                    // Close popup
                    setTimeout(function () {
                        window.close();
                        // If browser doesn't allow close, show no timer state
                        showNoTimer();
                    }, 500);
                })
                .catch(error => {
                    console.error('Error stopping timer:', error);
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-stop"></i> Berhenti';
                });
        });
    </script>
</body>

</html>