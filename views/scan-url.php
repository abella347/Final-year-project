<div class="scanner-container">
    <div class="scanner-header glass reveal">
        <div class="header-icon">
            <i class="fas fa-link"></i>
        </div>
        <div class="header-text">
            <h2>URL Threat Scanner</h2>
            <p>Enter a suspicious link to analyze it for phishing indicators, malicious redirects, and domain spoofing.</p>
        </div>
    </div>

    <div class="scanner-card glass reveal" style="--delay: 0.1s">
        <form id="url-scan-form" class="scan-form">
            <div class="input-group">
                <input type="text" id="url-input" placeholder="Enter a URL to scan e.g. http://suspicious-site.com" required>
                <button type="submit" id="scan-btn" class="btn-primary">
                    <i class="fas fa-search"></i>
                    <span>Scan URL</span>
                </button>
            </div>
        </form>

        <div id="scan-loading" class="scan-loading hidden">
            <div class="loader"></div>
            <p>Analyzing URL structure and domain reputation...</p>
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
                    <h3 id="result-url-display" class="text-truncate">Analyzing...</h3>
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
