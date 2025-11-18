const wrapper = document.querySelector('.wrapper');
function registerActive() {
    wrapper.classList.toggle('active');
}
function loginActive() {
    wrapper.classList.toggle('active');
}
  function scrollToTop() {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function revealOnScroll() {
      const reveals = document.querySelectorAll(".feature-text");
      reveals.forEach(el => {
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight - 100) {
          el.classList.add("visible");
        }
      });
    }

    const roomInfo = document.getElementById("roomInfo");
    const scrollTopBtn = document.getElementById("scrollTop");

    window.addEventListener("scroll", () => {
      const rect = roomInfo.getBoundingClientRect();
      if (rect.top < window.innerHeight - 100) {
        roomInfo.classList.add("active");
      }

      revealOnScroll();
      scrollTopBtn.style.display = (document.documentElement.scrollTop > 200) ? "block" : "none";
    });
// Line Chart (Doanh thu hàng tháng)
const ctxLine = document.getElementById('lineChart').getContext('2d');
new Chart(ctxLine, {
  type: 'line',
  data: {
    labels: ['Tháng 1', 'Tháng 3', 'Tháng 5', 'Tháng 7', 'Tháng 9', 'Tháng 11'],
    datasets: [{
      label: 'Doanh thu (VNĐ)',
      data: [5000000, 12000000, 20000000, 25000000, 30000000, 40000000],
      borderColor: '#4e73df',
      fill: false
    }]
  },
  options: {
    scales: {
      y: {
        ticks: {
          callback: function(value) {
            return value.toLocaleString('vi-VN', { style: 'currency', currency: 'VND' });
          }
        }
      }
    }
  }
});


// Donut Chart (Nguồn thu)
const ctxDonut = document.getElementById('donutChart').getContext('2d');
new Chart(ctxDonut, {
  type: 'doughnut',
  data: {
    labels: ['Trực tiếp', 'Mạng xã hội', 'Giới thiệu'],
    datasets: [{
      data: [55, 30, 15],
      backgroundColor: ['#1cc88a', '#36b9cc', '#4e73df']
    }]
  }
});
