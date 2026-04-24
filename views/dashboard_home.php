<div class="dashboard-home-wrapper">
    <!-- Stats Cards Row -->
    <div class="stats-grid">
        <div class="stat-card glass reveal" style="--delay: 0.1s">
            <div class="stat-icon-chip" style="background: rgba(37, 99, 235, 0.1); color: var(--primary);">
                <i class="fas fa-chart-bar"></i>
            </div>
            <div class="stat-body">
                <h3 class="counter" id="total-scans" data-target="0">0</h3>
                <p>Total Scans</p>
                <span class="trend up" id="total-trend">+0% from last week</span>
            </div>
        </div>
        <div class="stat-card glass reveal" style="--delay: 0.2s">
            <div class="stat-icon-chip" style="background: rgba(239, 68, 68, 0.1); color: var(--danger);">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="stat-body">
                <h3 class="counter" id="high-risk-scans" data-target="0">0</h3>
                <p>High-Risk Scans</p>
                <span class="subtitle" id="high-risk-percent">0% of total</span>
            </div>
        </div>
        <div class="stat-card glass reveal" style="--delay: 0.3s">
            <div class="stat-icon-chip" style="background: rgba(6, 182, 212, 0.1); color: var(--cyan);">
                <i class="fas fa-calendar-day"></i>
            </div>
            <div class="stat-body">
                <h3 class="counter" id="scans-today" data-target="0">0</h3>
                <p>Scans Today</p>
                <span class="subtitle">Live count</span>
            </div>
        </div>
        <div class="stat-card glass reveal" style="--delay: 0.4s">
            <div class="stat-icon-chip" style="background: rgba(34, 197, 94, 0.1); color: var(--success);">
                <i class="fas fa-trophy"></i>
            </div>
            <div class="stat-body">
                <h3 class="counter" id="quiz-best-score" data-target="0">0</h3>
                <p>Quiz Best Score</p>
                <span class="subtitle">Out of 10</span>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="charts-grid">
        <div class="chart-card reveal">
            <h3>Risk Distribution</h3>
            <div class="chart-container">
                <canvas id="riskDistributionChart"></canvas>
            </div>
        </div>
        <div class="chart-card reveal">
            <h3>Scan Activity (14 Days)</h3>
            <div class="chart-container">
                <canvas id="scanActivityChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Scans Table -->
    <div class="recent-scans">
        <div class="card-header">
            <h3>Recent Scans</h3>
            <a href="dashboard.php?page=history" class="btn-link">View All</a>
        </div>
        <div class="table-responsive">
            <table id="recent-scans-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Input Scanned</th>
                        <th>Risk Level</th>
                        <th>Score</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="5" class="text-center">Loading recent scans...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>