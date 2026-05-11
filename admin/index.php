
    <?php
include 'modul/header_admin.php';
include '../lib/koneksi.php';
?>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">
            <i class="fas fa-home"></i>
            <span>RumahImpian</span>
        </div>
        <nav>
            <a href="?page=beranda" class="active"><i class="fas fa-chart-line"></i> Beranda</a>
            <a href="?page=unit"><i class="fas fa-home"></i> Unit Rumah</a>
           
            <a href="?page=logout"><i class="fa fa-user"></i> logout</a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main">
        <?php
        $page = isset($_GET['page'])?$_GET['page']:null;
        switch ($page) {
            case 'beranda':
                include"modul/default.php";
                break;
             case 'unit':
                include"modul/unit.php";
                break;

                case 'logout':
                include"logout.php";
                break;
            
            // delet update
            case 'delunit':
                include"modul/del.unit.php";
            break;
            case 'editunit':
                include"modul/editunit.php";
            break;


                default:
                include"modul/default.php";
                break;

                
              
        }
        ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('salesChart').getContext('2d');
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul'],
            datasets: [{
                label: 'Target',
                data: [20, 35, 30, 45, 50, 55, 60],
                borderColor: '#0954f7',
                backgroundColor: 'rgba(0, 0, 0, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }, {
                label: 'Aktual',
                data: [25, 40, 38, 50, 55, 65, 72],
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 10
                    },
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            }
        }
    });
});
</script>
</body>
</html>