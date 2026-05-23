<?php
include 'Server/koneksi.php';
include 'sidebar.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Sistem - SembakoKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2 family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">
    <div class="flex flex-col md:flex-row min-h-screen">
        <div class="md:w-64 flex-shrink-0"></div>

        <main class="flex-1 p-6 md:p-8 mt-16 md:mt-0 overflow-x-hidden">
            <div class="mb-6 border-b pb-4">
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Notifikasi Sistem</h1>
                <p class="text-sm text-gray-500">Peringatan otomatis ketersediaan barang sisa stok kritis untuk pembelian ulang.</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden divide-y divide-gray-100">
                <?php
                $q_notif = mysqli_query($koneksi, "SELECT * FROM notifikasi ORDER BY id DESC");
                if (mysqli_num_rows($q_notif) == 0):
                ?>
                    <div class="p-8 text-center text-gray-400 space-y-2">
                        <i class="fa-solid fa-bell-slash text-4xl text-gray-300 block"></i>
                        <p class="text-sm">Aman! Tidak ada notifikasi sistem kritis saat ini.</p>
                    </div>
                <?php 
                endif;
                while($r_notif = mysqli_fetch_assoc($q_notif)):
                ?>
                    <div class="p-4 flex items-start space-x-4 hover:bg-gray-50/50 transition duration-150">
                        <div class="p-2.5 bg-red-50 text-red-500 rounded-xl mt-0.5">
                            <i class="fa-solid fa-triangle-exclamation text-base"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-gray-900"><?php echo $r_notif['pesan']; ?></p>
                            <span class="text-xs text-gray-400 block mt-1">
                                <i class="fa-regular fa-clock mr-1"></i> <?php echo date('d M Y, H:i', strtotime($r_notif['created_at'])); ?> WIB
                            </span>
                        </div>
                        <span class="text-xs px-2.5 py-1 bg-red-50 text-red-600 rounded-full font-medium uppercase tracking-wider scale-90">Stok Tipis</span>
                    </div>
                <?php endwhile; ?>
            </div>
        </main>
    </div>
</body>
</html>