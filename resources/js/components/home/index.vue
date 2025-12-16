<template>
  <div class="dashboard-container">
    <!-- Loading state -->
    <div v-if="loading" class="loading-wrapper">
      <div class="loading-content">
        <div class="spinner"></div>
        <p class="loading-text">Đang tải dữ liệu dashboard...</p>
      </div>
    </div>

    <!-- Dashboard content -->
    <div v-else class="dashboard-content">
    <!-- Header Section -->
    <!-- <div class="dashboard-header">
      <div class="row align-items-center">
        <div class="col-md-8">
          <h1 class="dashboard-title">
            <i class="fas fa-graduation-cap text-primary mr-3"></i>
            Hệ thống Quản lý Đào tạo
          </h1>
          <p class="dashboard-subtitle">Tổng quan hoạt động đào tạo và thống kê sinh viên</p>
        </div>
        <div class="col-md-4 text-right">
          <div class="current-time">
            <i class="fas fa-clock text-muted mr-2"></i>
            <span class="text-muted">{{ new Date().toLocaleDateString('vi-VN') }}</span>
          </div>
        </div>
      </div>
    </div> -->

    <!-- Stats Overview -->
    <div class="stats-section">
      <div class="section-header">
        <h2 class="section-title">
          <i class="fas fa-chart-bar text-primary mr-2"></i>
          Thống kê tổng quan hệ thống
        </h2>
        <p class="section-subtitle">Dữ liệu cập nhật theo thời gian thực</p>
      </div>

      <div class="row">
        <div class="col-xl-2 col-lg-4 col-md-6 mb-4">
          <div class="stat-card border-left-primary">
            <div class="stat-icon bg-primary">
              <i class="fas fa-user-graduate"></i>
            </div>
            <div class="stat-content">
              <div class="stat-number text-primary">{{ overview.total_students || 0 }}</div>
              <div class="stat-label">Tổng sinh viên</div>
              <div class="stat-trend">
                <i class="fas fa-arrow-up text-success"></i>
                <span class="text-success">+5.2%</span>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-2 col-lg-4 col-md-6 mb-4">
          <div class="stat-card border-left-success">
            <div class="stat-icon bg-success">
              <i class="fas fa-book-open"></i>
            </div>
            <div class="stat-content">
              <div class="stat-number text-success">{{ overview.active_courses || 0 }}</div>
              <div class="stat-label">Khóa học đang mở</div>
              <div class="stat-trend">
                <i class="fas fa-arrow-up text-success"></i>
                <span class="text-success">+12.8%</span>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-2 col-lg-4 col-md-6 mb-4">
          <div class="stat-card border-left-info">
            <div class="stat-icon bg-info">
              <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <div class="stat-content">
              <div class="stat-number text-info">{{ overview.total_groups || 0 }}</div>
              <div class="stat-label">Lớp học hoạt động</div>
              <div class="stat-trend">
                <i class="fas fa-arrow-up text-success"></i>
                <span class="text-success">+8.1%</span>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-2 col-lg-4 col-md-6 mb-4">
          <div class="stat-card border-left-warning">
            <div class="stat-icon bg-warning">
              <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-content">
              <div class="stat-number text-warning">{{ overview.monthly_activities || 0 }}</div>
              <div class="stat-label">Hoạt động/tháng</div>
              <div class="stat-trend">
                <i class="fas fa-arrow-down text-danger"></i>
                <span class="text-danger">-2.3%</span>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-2 col-lg-4 col-md-6 mb-4">
          <div class="stat-card border-left-success">
            <div class="stat-icon bg-success">
              <i class="fas fa-user-check"></i>
            </div>
            <div class="stat-content">
              <div class="stat-number text-success">{{ overview.attendance_rate || 0 }}%</div>
              <div class="stat-label">Tỷ lệ điểm danh</div>
              <div class="stat-trend">
                <i class="fas fa-minus text-muted"></i>
                <span class="text-muted">0.0%</span>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-2 col-lg-4 col-md-6 mb-4">
          <div class="stat-card border-left-primary">
            <div class="stat-icon bg-primary">
              <i class="fas fa-graduation-cap"></i>
            </div>
            <div class="stat-content">
              <div class="stat-number text-primary">{{ overview.graduates_this_year || 0 }}</div>
              <div class="stat-label">Tốt nghiệp năm nay</div>
              <div class="stat-trend">
                <i class="fas fa-arrow-up text-success"></i>
                <span class="text-success">+15.7%</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>


    <div class="row equal-row mb-4">
      <div class="col-md-8">
        <div class="card1 shadow-sm p-3">
          <h5 class="card-title text-center">Tổng quan tài chính: Doanh thu vs Chi phí</h5>
          <apexchart
            type="line"
            height="350"
            :options="financialChart.chartOptions"
            :series="financialChart.series"
          />
        </div>
      </div>
      <div class="col-md-4">
        <div class="card1 shadow-sm p-3">
          <h5 class="card-title text-center">Trạng thái sinh viên</h5>
          <apexchart type="donut" height="360" :options="studentStatusChart.options" :series="studentStatusChart.series" />
        </div>
      </div>
    </div>
    <div class="row equal-row mb-4">
      <div class="col-md-4">
        <div class="card1 shadow-sm p-3">
          <h5 class="card-title text-center">Xu hướng điểm danh</h5>
          <apexchart type="line" height="350" :options="attendanceChart.chartOptions" :series="attendanceChart.series" />
        </div>
      </div>
      <div class="col-md-4">
        <div class="card1 shadow-sm p-3">
          <h5 class="card-title text-center">Tỷ lệ hoàn thành khóa học</h5>
          <apexchart type="bar" height="350" :options="completionChart.chartOptions" :series="completionChart.series" />
        </div>
      </div>
      <div class="col-md-4">
        <div class="card1 shadow-sm p-3">
          <h5 class="card-title text-center">Pipeline tốt nghiệp</h5>
          <apexchart type="donut" height="350" :options="graduationChart.options" :series="graduationChart.series" />
        </div>
      </div>
    </div>

    <!-- Thông tin kỳ học hiện tại và tình trạng công nợ -->
    <div class="row equal-row mb-4">
      <div class="col-md-6">
        <div class="card shadow border-0 h-100">
          <div class="card-header bg-info text-white py-3">
            <h6 class="m-0 font-weight-bold">
              <i class="fas fa-calendar-alt mr-2"></i>
              Hoạt động kỳ học hiện tại
            </h6>
          </div>
          <div class="card-body p-4">
            <div class="text-center mb-4">
              <h5 class="text-info font-weight-bold">{{ termActivity.current_term || 'Đang cập nhật...' }}</h5>
            </div>
            <div class="row">
              <div class="col-6 mb-3">
                <div class="card border-0 shadow-sm" style="border-left: 4px solid #28a745 !important;">
                  <div class="card-body text-center py-3">
                    <h4 class="font-weight-bold text-success mb-1">{{ termActivity.total_courses || 0 }}</h4>
                    <small class="text-muted text-uppercase">Khóa học</small>
                  </div>
                </div>
              </div>
              <div class="col-6 mb-3">
                <div class="card border-0 shadow-sm" style="border-left: 4px solid #17a2b8 !important;">
                  <div class="card-body text-center py-3">
                    <h4 class="font-weight-bold text-info mb-1">{{ termActivity.total_groups || 0 }}</h4>
                    <small class="text-muted text-uppercase">Lớp học</small>
                  </div>
                </div>
              </div>
              <div class="col-6">
                <div class="card border-0 shadow-sm" style="border-left: 4px solid #ffc107 !important;">
                  <div class="card-body text-center py-3">
                    <h4 class="font-weight-bold text-warning mb-1">{{ termActivity.total_activities || 0 }}</h4>
                    <small class="text-muted text-uppercase">Hoạt động</small>
                  </div>
                </div>
              </div>
              <div class="col-6">
                <div class="card border-0 shadow-sm" style="border-left: 4px solid #007bff !important;">
                  <div class="card-body text-center py-3">
                    <h4 class="font-weight-bold text-primary mb-1">{{ termActivity.active_students || 0 }}</h4>
                    <small class="text-muted text-uppercase">SV tham gia</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card1 shadow-sm p-3">
          <h5 class="card-title text-center">Tình trạng công nợ</h5>
          <apexchart type="donut" height="350" :options="debtChart.options" :series="debtChart.series" />
        </div>
      </div>
    </div>
    </div> <!-- End dashboard content -->

  </div>
</template>


<script>
import axios from 'axios';

export default {
  data() {
    return {
      loading: true,
      overview: {},
      termActivity: {},
      // Chart: Trạng thái sinh viên
      studentStatusChart: {
        options: {
          labels: [],
          colors: ['#28a745', '#ffc107', '#dc3545', '#6c757d', '#17a2b8'],
          legend: {
            position: 'bottom'
          }
        },
        series: []
      },
      // Chart: Tổng quan tài chính
      financialChart: {
        chartOptions: {
          chart: { id: 'financial-chart' },
          xaxis: { categories: [] },
          colors: ['#28a745', '#dc3545'],
          stroke: { width: 2 },
          markers: { size: 5 },
          dataLabels: { enabled: false },
          legend: { position: 'top' }
        },
        series: []
      },
      // Chart 3: Bar Chart - Hiệu suất hoạt động của các khoa (điểm trung bình hoặc chỉ số hoạt động)
      chart3: {
        chartOptions: {
          chart: { id: 'dept-performance-chart' },
          xaxis: {
            categories: ['Kỹ thuật', 'Quản trị', 'Nghệ thuật', 'Khoa học', 'Y']
          },
          colors: ['#3949AB']
        },
        series: [
          { name: 'Chỉ số hiệu suất', data: [85, 78, 90, 80, 88] }
        ]
      },
      // Chart: Xu hướng điểm danh
      attendanceChart: {
        chartOptions: {
          chart: { id: 'attendance-chart' },
          xaxis: { categories: [] },
          colors: ['#17a2b8'],
          stroke: { width: 3 },
          markers: { size: 6 },
          dataLabels: { enabled: false }
        },
        series: []
      },
      // Chart: Tỷ lệ hoàn thành khóa học
      completionChart: {
        chartOptions: {
          chart: { id: 'completion-chart', type: 'bar' },
          xaxis: { categories: [] },
          colors: ['#28a745'],
          dataLabels: { enabled: false },
          plotOptions: {
            bar: {
              horizontal: false,
              columnWidth: '55%',
              endingShape: 'rounded'
            }
          }
        },
        series: []
      },
      // Chart: Pipeline tốt nghiệp
      graduationChart: {
        options: {
          labels: [],
          colors: ['#28a745', '#17a2b8', '#dc3545'],
          legend: {
            position: 'bottom'
          }
        },
        series: []
      },

      // Chart: Tình trạng công nợ
      debtChart: {
        options: {
          labels: [],
          colors: ['#28a745', '#ffc107', '#dc3545'],
          legend: {
            position: 'bottom'
          }
        },
        series: []
      },
    }
  },
  async mounted() {
    console.log('Dashboard component mounted');
    await this.loadDashboardData();
  },
  methods: {
    async loadDashboardData() {
      try {
        console.log('Loading dashboard data...');
        this.loading = true;
        const response = await axios.get('/admin/api/dashboard/data');

        console.log('Response:', response);
        if (response.success) {
          const data = response.data;

          // Cập nhật thống kê tổng quan
          this.overview = data.overview;



          // Cập nhật hoạt động kỳ học
          this.termActivity = data.term_activity;

          // Cập nhật chart trạng thái sinh viên
          this.studentStatusChart.options.labels = data.student_status_distribution.labels;
          this.studentStatusChart.series = data.student_status_distribution.series;

          // Cập nhật chart tài chính
          this.financialChart.chartOptions.xaxis.categories = data.financial_overview.categories;
          setTimeout(() => {
            this.financialChart.series = [
              { name: 'Doanh thu (triệu VNĐ)', data: data.financial_overview.revenue },
              { name: 'Chi phí (triệu VNĐ)', data: data.financial_overview.expenses }
            ];
          }, 500);

          // Cập nhật chart điểm danh
          this.attendanceChart.chartOptions.xaxis.categories = data.attendance_trends.categories;
          this.attendanceChart.series = [
            { name: 'Tỷ lệ điểm danh (%)', data: data.attendance_trends.attendance_rates }
          ];

          // Cập nhật chart hoàn thành khóa học
          this.completionChart.chartOptions.xaxis.categories = data.course_completion_rates.categories;
          this.completionChart.series = [
            { name: 'Tỷ lệ hoàn thành (%)', data: data.course_completion_rates.completion_rates }
          ];

          // Cập nhật chart pipeline tốt nghiệp
          this.graduationChart.options.labels = data.graduation_pipeline.labels;
          this.graduationChart.series = data.graduation_pipeline.series;

          // Cập nhật chart tình trạng công nợ
          this.debtChart.options.labels = data.debt_status.labels;
          this.debtChart.series = data.debt_status.series;
        }
      } catch (error) {
        console.error('Lỗi khi tải dữ liệu dashboard:', error);
        console.log('Error:', error);
        // Nếu lỗi authentication, có thể hiển thị dữ liệu mẫu hoặc thông báo
        if (error.status === 401) {
          console.log('Chưa đăng nhập, sử dụng dữ liệu mẫu');
          this.loadSampleData();
        } else {
          console.log('Lỗi khác, vẫn sử dụng dữ liệu mẫu');
          this.loadSampleData();
        }
      } finally {
        this.loading = false;
      }
    },

    loadSampleData() {
      console.log('Loading sample data...');
      // Dữ liệu mẫu khi chưa đăng nhập
      this.overview = {
        total_students: 1250,
        active_courses: 45,
        total_groups: 120,
        monthly_activities: 85,
        attendance_rate: 87.5,
        graduates_this_year: 320
      };



      this.termActivity = {
        current_term: 'Học kỳ 1 - 2024-2025',
        total_courses: 45,
        total_groups: 120,
        total_activities: 85,
        active_students: 1180
      };

      this.studentStatusChart.options.labels = ['Đang học', 'Tạm nghỉ', 'Thôi học', 'Tốt nghiệp'];
      this.studentStatusChart.series = [1050, 80, 45, 320];

      // Cập nhật chart tài chính mẫu
      this.financialChart.chartOptions.xaxis.categories = ['01/2025', '02/2025', '03/2025', '04/2025', '05/2025', '06/2025'];
      setTimeout(() => {
        this.financialChart.series = [
          { name: 'Doanh thu (triệu VNĐ)', data: [50, 65, 70, 80, 90, 95] },
          { name: 'Chi phí (triệu VNĐ)', data: [30, 45, 50, 60, 70, 75] }
        ];
      }, 500);

      // Cập nhật chart điểm danh mẫu
      this.attendanceChart.chartOptions.xaxis.categories = ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'];
      this.attendanceChart.series = [
        { name: 'Tỷ lệ điểm danh (%)', data: [85, 88, 92, 87, 90, 85, 80] }
      ];

      // Cập nhật chart hoàn thành khóa học mẫu
      this.completionChart.chartOptions.xaxis.categories = ['Kỳ 1-2024', 'Kỳ 2-2024', 'Kỳ 3-2024', 'Kỳ 1-2025'];
      this.completionChart.series = [
        { name: 'Tỷ lệ hoàn thành (%)', data: [78, 82, 85, 88] }
      ];

      // Cập nhật chart pipeline tốt nghiệp mẫu
      this.graduationChart.options.labels = ['Sắp tốt nghiệp', 'Đã tốt nghiệp', 'Nguy cơ bỏ học'];
      this.graduationChart.series = [120, 320, 25];

      // Cập nhật chart tình trạng công nợ mẫu
      this.debtChart.options.labels = ['Đã thanh toán', 'Chờ thanh toán', 'Đã hủy'];
      this.debtChart.series = [850, 180, 45];
    }
  },
};
</script>

<style scoped>
/* Dashboard Container */
.dashboard-container {
  min-height: 100vh;
  background: #f8f9fa;
  padding: 0;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.dashboard-content {
  padding: 2rem;
  max-width: 1400px;
  margin: 0 auto;
}

/* Loading */
.loading-wrapper {
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 100vh;
  background: #f8f9fa;
}

.loading-content {
  text-align: center;
  color: #495057;
}

.spinner {
  width: 50px;
  height: 50px;
  border: 4px solid #e9ecef;
  border-top: 4px solid #007bff;
  border-radius: 50%;
  animation: spin 1s linear infinite;
  margin: 0 auto 1rem;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

.loading-text {
  font-size: 1.1rem;
  font-weight: 500;
  margin: 0;
  color: #6c757d;
}

/* Header */
.dashboard-header {
  background: white;
  border-radius: 12px;
  padding: 2rem;
  margin-bottom: 2rem;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  border: 1px solid #e9ecef;
}

.dashboard-title {
  font-size: 2rem;
  font-weight: 600;
  margin: 0 0 0.5rem 0;
  color: #2c3e50;
}

.dashboard-subtitle {
  font-size: 1rem;
  margin: 0;
  color: #6c757d;
  font-weight: 400;
}

.current-time {
  font-size: 0.9rem;
  padding: 0.5rem 1rem;
  background: #f8f9fa;
  border-radius: 8px;
  border: 1px solid #e9ecef;
}

/* Section Headers */
.section-header {
  margin-bottom: 2rem;
}

.section-title {
  font-size: 1.5rem;
  font-weight: 600;
  color: #2c3e50;
  margin: 0 0 0.5rem 0;
}

.section-subtitle {
  font-size: 0.9rem;
  color: #6c757d;
  margin: 0;
}

/* Stats Section */
.stats-section {
  margin-bottom: 3rem;
}

.stat-card {
  background: white;
  border-radius: 12px;
  padding: 1.5rem;
  display: flex;
  align-items: center;
  gap: 1rem;
  transition: all 0.3s ease;
  border: 1px solid #e9ecef;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  position: relative;
  overflow: hidden;
}

.stat-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.border-left-primary { border-left: 4px solid #007bff !important; }
.border-left-success { border-left: 4px solid #28a745 !important; }
.border-left-info { border-left: 4px solid #17a2b8 !important; }
.border-left-warning { border-left: 4px solid #ffc107 !important; }

.stat-icon {
  width: 50px;
  height: 50px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.25rem;
  color: white;
  flex-shrink: 0;
}

.bg-primary { background-color: #007bff !important; }
.bg-success { background-color: #28a745 !important; }
.bg-info { background-color: #17a2b8 !important; }
.bg-warning { background-color: #ffc107 !important; }

.stat-content {
  flex: 1;
}

.stat-number {
  font-size: 1.8rem;
  font-weight: 700;
  line-height: 1;
  margin-bottom: 0.25rem;
}

.stat-label {
  font-size: 0.85rem;
  color: #6c757d;
  font-weight: 500;
  margin-bottom: 0.25rem;
}

.stat-trend {
  font-size: 0.75rem;
  font-weight: 500;
}



/* Responsive Design */
@media (max-width: 768px) {
  .dashboard-content {
    padding: 1rem;
  }

  .dashboard-title {
    font-size: 1.5rem;
  }

  .dashboard-header {
    padding: 1.5rem;
  }

  .stat-card {
    padding: 1rem;
  }

  .academic-card {
    padding: 1rem;
  }

  .stat-number {
    font-size: 1.5rem;
  }

  .metric-item {
    flex-direction: column;
    text-align: center;
    gap: 0.5rem;
    padding: 0.75rem;
  }

  .academic-metrics {
    flex-direction: column;
    gap: 0.75rem;
  }
}

@media (max-width: 480px) {
  .dashboard-header {
    padding: 1rem;
  }

  .dashboard-title {
    font-size: 1.25rem;
  }

  .dashboard-subtitle {
    font-size: 0.9rem;
  }

  .current-time {
    margin-top: 1rem;
    text-align: left;
  }

  .stat-card {
    flex-direction: column;
    text-align: center;
    gap: 0.75rem;
    padding: 1rem;
  }

  .stat-icon {
    width: 40px;
    height: 40px;
  }

  .stat-number {
    font-size: 1.25rem;
  }
}
</style>
