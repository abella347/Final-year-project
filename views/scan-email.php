<div class="scanner-container">
    <div class="scanner-header glass reveal">
        <div class="header-icon">
            <i class="fas fa-envelope-open-text"></i>
        </div>
        <div class="header-text">
            <h2>Email Content Scanner</h2>
            <p>Paste the full content of a suspicious email or its headers to detect urgency tactics, spoofing, and malicious links.</p>
        </div>
    </div>

    <div class="scanner-card glass reveal" style="--delay: 0.1s">
        <form id="email-scan-form" class="scan-form">
            <textarea id="email-content" rows="10" placeholder="Paste full email content or headers here..." required></textarea>
            <button type="submit" id="scan-btn" class="btn-primary mt-3">
                <i class="fas fa-shield-alt"></i>
                <span>Scan Email</span>
            </button>
        </form>

        <div id="scan-loading" class="scan-loading hidden">
            <div class="loader"></div>
            <p>Analyzing email patterns and metadata...</p>
        </div>
    </div>

    <div id="scan-result" class="scan-result-card glass hidden">
        <div class="result-grid">
            <div class="result-score">
                <div class="score-circle-wrap">
                    <svg viewBox="0 0 36 36" class="circular-chart">
                        <path class="circle-bg" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        <path id="score-path" class="circle" stroke-dasharray="0, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        <text x="18" y="20.35" class="percentage" id="score-text">0</text>
                    </svg>
                </div>
                <p>Risk Score</p>
            </div>
            <div class="result-details">
                <div class="result-header">
                    <h3>Email Analysis Result</h3>
                    <span id="risk-level-badge" class="badge-risk">Low Risk</span>
                </div>
                
                <div class="indicators-section">
                    <h4>Threat Indicators Found:</h4>
                    <ul id="threat-indicators" class="indicators-list">
                        <!-- Populated by JS -->
                    </ul>
                </div>

                <div class="recommendation-box">
                    <i class="fas fa-info-circle"></i>
                    <p id="recommendation-text">Our analysis is complete. Follow the recommendation below.</p>
                </div>
            </div>
        </div>
    </div>
</div>
