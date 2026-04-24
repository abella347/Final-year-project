document.addEventListener('DOMContentLoaded', function() {
    // 0. Trigger Reveal Animations
    setTimeout(() => {
        document.querySelectorAll('.reveal').forEach((el, index) => {
            setTimeout(() => {
                el.classList.add('active');
            }, index * 80);
        });
    }, 100);

    // 1. Initialize Global State & Helpers
    const body = document.body;
    const themeToggle = document.getElementById('theme-toggle');
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar = document.querySelector('.sidebar');

    // 2. Theme Management
    if (localStorage.getItem('theme') === 'light') {
        body.classList.add('light-mode');
        if (themeToggle) themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
    }

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            body.classList.toggle('light-mode');
            const isLight = body.classList.contains('light-mode');
            localStorage.setItem('theme', isLight ? 'light' : 'dark');
            themeToggle.innerHTML = isLight ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
        });
    }

    // 3. Sidebar Toggle
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('open');
        });
    }

    // 4. Toast System
    window.showToast = (message, type = 'success') => {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        
        let icon = 'fa-check-circle';
        if (type === 'error') icon = 'fa-exclamation-circle';
        if (type === 'warning') icon = 'fa-exclamation-triangle';
        if (type === 'info') icon = 'fa-info-circle';

        toast.innerHTML = `
            <i class="fas ${icon}"></i>
            <span>${message}</span>
        `;
        
        container.appendChild(toast);
        setTimeout(() => {
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    };

    // 5. Value Animation
    function animateValue(id, start, end, duration) {
        const obj = document.getElementById(id);
        if (!obj) return;
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            obj.innerHTML = Math.floor(progress * (end - start) + start);
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    }

    // 6. Dashboard Home Logic — define FIRST so it's always available to event listeners
    window.fetchDashboardData = async function fetchDashboardData() {
        try {
            const response = await fetch(window.BASE_URL + '/api/stats.php');
            const result = await response.json();
            
            if (result.success) {
                // Stats Cards
                animateValue('total-scans', 0, result.stats.total, 1000);
                animateValue('high-risk-scans', 0, result.stats.high_risk, 1000);
                animateValue('scans-today', 0, result.stats.today, 1000);
                animateValue('quiz-best-score', 0, result.stats.best_score, 1000);

                const hrPercent = result.stats.total > 0 ? Math.round((result.stats.high_risk / result.stats.total) * 100) : 0;
                document.getElementById('high-risk-percent').textContent = `${hrPercent}% of total`;
                document.getElementById('total-trend').textContent = `${result.stats.trend} from last week`;

                // Recent Scans Table
                const tableBody = document.querySelector('#recent-scans-table tbody');
                if (result.recent && result.recent.length > 0) {
                    tableBody.innerHTML = result.recent.map(scan => `
                        <tr>
                            <td>${new Date(scan.created_at).toLocaleDateString()}</td>
                            <td><span class="badge-type">${scan.type}</span></td>
                            <td class="text-truncate" style="max-width: 250px;">${scan.input}</td>
                            <td><span class="badge-risk badge-${scan.risk_level.toLowerCase()}">${scan.risk_level}</span></td>
                            <td><strong>${scan.risk_score}</strong></td>
                        </tr>
                    `).join('');
                } else {
                    tableBody.innerHTML = '<tr><td colspan="5" class="text-center">No scans yet. Try scanning a URL above.</td></tr>';
                }

                // Charts
                renderCharts(result.distribution, result.activity);
            }
        } catch (error) {
            console.error('Error fetching dashboard data:', error);
        }
    }

    // Call on page load only when home tab elements exist
    if (document.getElementById('total-scans')) {
        fetchDashboardData();
    }

    // Track chart instances so we can destroy before re-render
    window._chartInstances = window._chartInstances || {};

    window.renderCharts = function renderCharts(distribution, activity) {
        const riskCtx = document.getElementById('riskDistributionChart');
        if (riskCtx) {
            if (window._chartInstances.risk) { window._chartInstances.risk.destroy(); }
            const labels = distribution.map(d => d.risk_level);
            const data = distribution.map(d => d.count);
            window._chartInstances.risk = new Chart(riskCtx, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: data,
                        backgroundColor: ['#22c55e', '#f59e0b', '#ef4444'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom', labels: { color: '#94a3b8', font: { family: 'Plus Jakarta Sans' } } } }
                }
            });
        }

        const activityCtx = document.getElementById('scanActivityChart');
        if (activityCtx) {
            if (window._chartInstances.activity) { window._chartInstances.activity.destroy(); }
            window._chartInstances.activity = new Chart(activityCtx, {
                type: 'line',
                data: {
                    labels: activity.map(a => a.date),
                    datasets: [{
                        label: 'Scans',
                        data: activity.map(a => a.count),
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#94a3b8' } },
                        x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
                    },
                    plugins: { legend: { display: false } }
                }
            });
        }
    }

    // Listen for scan completion events and refresh dashboard data
    window.addEventListener('phishguard:scanComplete', () => {
        // Always fetch fresh stats — fetchDashboardData safely skips DOM updates if elements aren't present
        setTimeout(fetchDashboardData, 600);
    });

    // 7. URL Scan Logic
    const urlForm = document.getElementById('url-scan-form');
    if (urlForm) {
        urlForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const urlInput = document.getElementById('url-input');
            const scanBtn = document.getElementById('scan-btn');
            const loading = document.getElementById('scan-loading');
            const resultCard = document.getElementById('scan-result');
            
            loading.classList.remove('hidden');
            resultCard.classList.add('hidden');
            scanBtn.disabled = true;
            scanBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Scanning...</span>';

            try {
                const response = await fetch(window.BASE_URL + '/api/scan_url.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `_csrf=${encodeURIComponent(window.CSRF_TOKEN)}&url=${encodeURIComponent(urlInput.value)}`
                });
                const result = await response.json();
                if (result.success) {
                    showScanResult(result);
                    showToast('Scan complete — URL analyzed successfully', 'success');
                    // Refresh dashboard stats if visible
                    // Always refresh dashboard data - fetchDashboardData guards its own elements
                    if (typeof fetchDashboardData === 'function') {
                        setTimeout(fetchDashboardData, 600);
                    }
                } else {
                    showToast(result.message || 'Scan failed', 'error');
                }
            } catch (error) {
                console.error('Scan Error:', error);
                showToast('Network error. Please try again.', 'error');
            } finally {
                loading.classList.add('hidden');
                scanBtn.disabled = false;
                scanBtn.innerHTML = '<i class="fas fa-search"></i> <span>Scan URL</span>';
            }
        });
    }

    // 8. Email Scan Logic
    const emailForm = document.getElementById('email-scan-form');
    if (emailForm) {
        emailForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const contentInput = document.getElementById('email-content');
            const scanBtn = document.getElementById('scan-btn');
            const loading = document.getElementById('scan-loading');
            const resultCard = document.getElementById('scan-result');

            loading.classList.remove('hidden');
            resultCard.classList.add('hidden');
            scanBtn.disabled = true;

            try {
                const response = await fetch(window.BASE_URL + '/api/scan_email.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `_csrf=${encodeURIComponent(window.CSRF_TOKEN)}&content=${encodeURIComponent(contentInput.value)}`
                });
                const result = await response.json();
                if (result.success) {
                    showScanResult(result);
                    showToast('Scan complete — email analyzed successfully', 'success');
                    // Refresh dashboard stats if visible
                    // Always refresh dashboard data - fetchDashboardData guards its own elements
                    if (typeof fetchDashboardData === 'function') {
                        setTimeout(fetchDashboardData, 600);
                    }
                } else {
                    showToast(result.message || 'Scan failed', 'error');
                }
            } catch (error) {
                console.error('Scan Error:', error);
                showToast('Network error. Please try again.', 'error');
            } finally {
                loading.classList.add('hidden');
                scanBtn.disabled = false;
                scanBtn.innerHTML = '<i class="fas fa-shield-alt"></i> <span>Scan Email</span>';
            }
        });
    }

    function showScanResult(data) {
        const resultCard = document.getElementById('scan-result');
        const scorePath = document.getElementById('score-path');
        const scoreText = document.getElementById('score-text');
        const riskBadge = document.getElementById('risk-level-badge');
        const indicatorsList = document.getElementById('threat-indicators');
        const recommendation = document.getElementById('recommendation-text');
        const urlDisplay = document.getElementById('result-url-display');

        resultCard.classList.remove('hidden');
        const score = data.score;
        scorePath.setAttribute('stroke-dasharray', `${score}, 100`);
        let color = '#22c55e';
        if (score > 60) color = '#ef4444';
        else if (score > 30) color = '#f59e0b';
        scorePath.style.stroke = color;
        scoreText.textContent = score;

        riskBadge.className = `badge-risk badge-${data.risk_level.toLowerCase()}`;
        riskBadge.textContent = `${data.risk_level} Risk`;
        if (urlDisplay && data.url) urlDisplay.textContent = data.url;

        if (data.indicators && data.indicators.length > 0) {
            indicatorsList.innerHTML = data.indicators.map(ind => `<li>${ind}</li>`).join('');
        } else {
            indicatorsList.innerHTML = '<li style="color: var(--success); border:none;">No major threats detected.</li>';
        }
        recommendation.textContent = data.recommendation;
        resultCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    // 9. Quiz Logic
    const questions = [
        { q: "What is phishing?", options: ["Fraudulent attempt to steal credentials via fake websites/emails", "A type of deep-sea fishing", "Installing software updates", "Sending spam emails to friends"], correct: 0 },
        { q: "Which URL is most suspicious?", options: ["https://www.paypal.com/login", "http://paypa1-secure.tk/login", "https://security.paypal.com", "https://paypal.me/user"], correct: 1 },
        { q: "An email asks you to 'verify your account immediately or it will be suspended.' What is this?", options: ["A helpful reminder", "Standard security procedure", "Urgency tactic used in phishing", "A system update notification"], correct: 2 },
        { q: "A padlock icon (HTTPS) on a website means?", options: ["The site is 100% safe and trustworthy", "The connection is encrypted, NOT that the site is trustworthy", "The website is a government site", "The site is free from all viruses"], correct: 1 },
        { q: "You receive an email from 'support@g00gle.com'. What should you do?", options: ["Reply with your password", "Click the link to check your account", "Do not click anything — the domain is spoofed", "Forward it to your manager"], correct: 2 },
        { q: "What is spear phishing?", options: ["Phishing that only happens in summer", "A targeted phishing attack aimed at a specific individual", "Sending emails to millions of people", "Phishing via phone calls"], correct: 1 },
        { q: "Which of these is a sign of a phishing email?", options: ["Professional greeting with your full name", "Perfect grammar and high-res logos", "Generic greeting like 'Dear Customer' with urgent action request", "A link to the official company website"], correct: 2 },
        { q: "What should you do if you accidentally clicked a phishing link?", options: ["Nothing, just close the tab", "Disconnect from internet, change passwords, notify IT", "Click more links to see where they go", "Wait and see if anything happens"], correct: 1 },
        { q: "Two-factor authentication protects you from phishing because?", options: ["It makes your password unhackable", "Attacker needs your password AND your second factor", "It stops you from clicking bad links", "It deletes phishing emails automatically"], correct: 1 },
        { q: "What is the safest way to visit your bank's website?", options: ["Click the link in an email from them", "Search for 'my bank login' on Google", "Type the URL directly into the browser address bar", "Click a social media ad for the bank"], correct: 2 }
    ];

    let currentQ = 0, score = 0, canAnswer = true, shuffledQuestions = [...questions];
    const quizBox = document.getElementById('quiz-box');
    if (quizBox) {
        document.getElementById('start-quiz')?.addEventListener('click', () => {
            // Shuffle questions using Fisher-Yates on a copy
            shuffledQuestions = [...questions].sort(() => Math.random() - 0.5);
            document.getElementById('quiz-intro').classList.add('hidden');
            quizBox.classList.remove('hidden');
            loadQuestion();
        });

        window.selectOption = async (idx) => {
            if (!canAnswer) return;
            canAnswer = false;
            const q = shuffledQuestions[currentQ];
            const opts = document.querySelectorAll('.option-card');
            if (idx === q.correct) {
                opts[idx].classList.add('correct');
                score++;
            } else {
                opts[idx].classList.add('wrong');
                opts[q.correct].classList.add('correct');
            }
            setTimeout(() => {
                currentQ++;
                if (currentQ < questions.length) loadQuestion();
                else showQuizResult();
            }, 1500);
        };

        function loadQuestion() {
            canAnswer = true;
            const q = shuffledQuestions[currentQ];
            document.getElementById('current-q-num').textContent = currentQ + 1;
            document.getElementById('question-text').textContent = q.q;
            document.getElementById('quiz-progress-bar').style.width = `${((currentQ) / questions.length) * 100}%`;
            document.getElementById('options-grid').innerHTML = q.options.map((o, i) => `
                <div class="option-card" onclick="selectOption(${i})">
                    <span class="option-letter">${String.fromCharCode(65+i)}</span>
                    <span class="option-text">${o}</span>
                </div>
            `).join('');
        }

        async function showQuizResult() {
            quizBox.classList.add('hidden');
            const resultDiv = document.getElementById('quiz-result');
            resultDiv.classList.remove('hidden');
            document.getElementById('final-score-num').textContent = score;
            try {
                await fetch(window.BASE_URL + '/api/save_quiz.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `_csrf=${encodeURIComponent(window.CSRF_TOKEN)}&score=${score}&total=10`
                });
                // Refresh dashboard so best quiz score updates immediately
                window.dispatchEvent(new CustomEvent('phishguard:scanComplete'));
            } catch (e) {
                console.error('Quiz save error:', e);
            }
        }

        document.getElementById('restart-quiz')?.addEventListener('click', () => {
            currentQ = 0; score = 0;
            shuffledQuestions = [...questions];
            document.getElementById('quiz-result').classList.add('hidden');
            document.getElementById('quiz-intro').classList.remove('hidden');
        });
    }

    // 10. Profile Update Logic
    const profileForm = document.getElementById('update-profile-form');
    if (profileForm) {
        // Live avatar preview when file is selected
        document.getElementById('avatar-input')?.addEventListener('change', function() {
            const file = this.files[0];
            if (!file) return;
            if (file.size > 2 * 1024 * 1024) {
                showToast('Image must be under 2MB', 'error');
                this.value = ''; return;
            }
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById('avatar-preview').src = e.target.result;
            };
            reader.readAsDataURL(file);
        });

        profileForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            e.stopPropagation();
            const btn = document.getElementById('save-profile-btn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';

            const formData = new FormData(profileForm);
            formData.set('_csrf', window.CSRF_TOKEN);

            try {
                const res = await fetch(window.BASE_URL + '/api/update_profile.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await res.json();
                if (result.success) {
                    showToast(result.message || 'Profile updated!', 'success');
                    if (result.display_name) {
                        const sidebarName = document.getElementById('sidebar-display-name');
                        if (sidebarName) sidebarName.textContent = result.display_name;
                    }
                    if (result.profile_picture) {
                        const ts = '?t=' + Date.now();
                        const sidebarAvatar = document.getElementById('sidebar-avatar');
                        if (sidebarAvatar) sidebarAvatar.src = result.profile_picture + ts;
                        const preview = document.getElementById('avatar-preview');
                        if (preview) preview.src = result.profile_picture + ts;
                    }
                } else {
                    showToast(result.message || 'Update failed', 'error');
                }
            } catch (err) {
                console.error('Profile update error:', err);
                showToast('Failed to update profile', 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-save"></i> Save Profile';
            }
        });
    }

    // 10b. Settings Logic
    const settingsForm = document.getElementById('change-password-form');
    if (settingsForm) {
        settingsForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const fd = new FormData(settingsForm);
            try {
                const response = await fetch(window.BASE_URL + '/api/settings.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `_csrf=${encodeURIComponent(window.CSRF_TOKEN)}&current_password=${encodeURIComponent(fd.get('current_password'))}&new_password=${encodeURIComponent(fd.get('new_password'))}&confirm_password=${encodeURIComponent(fd.get('confirm_password'))}`
                });
                const res = await response.json();
                if (res.success) { 
                    showToast(res.message, 'success'); 
                    settingsForm.reset(); 
                }
                else showToast(res.message, 'error');
            } catch (e) { 
                console.error('Settings error:', e);
                showToast('Network error', 'error'); 
            }
        });
    }

    // Delete Account Modal
    const deleteBtn = document.getElementById('delete-account-btn');
    if (deleteBtn) {
        deleteBtn.addEventListener('click', () => document.getElementById('delete-modal').classList.remove('hidden'));
        document.getElementById('cancel-delete')?.addEventListener('click', () => document.getElementById('delete-modal').classList.add('hidden'));
        document.getElementById('cancel-delete-btn')?.addEventListener('click', () => document.getElementById('delete-modal').classList.add('hidden'));
    }
});
