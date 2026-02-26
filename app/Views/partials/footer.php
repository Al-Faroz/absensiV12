<footer class="footer">
    <div class="container-fluid d-flex justify-content-between">
        <span class="text-muted d-block text-center text-sm-start d-sm-inline-block">
            Copyright © <?= date('Y'); ?> <a href="#" target="_blank">MTsN 4 Jombang</a>. All rights reserved.
        </span>
        <span class="float-none float-sm-end mt-1 mt-sm-0 text-end">
            By <a href="#" target="_blank">LemahTeles</a>
        </span>
    </div>
    <style>
        .fab-refresh {
            position: fixed;
            bottom: 20px;
            /* Jarak dari bawah */
            right: 20px;
            /* Jarak dari kanan */
            width: 50px;
            height: 50px;
            background-color: #3b82f6;
            /* Warna Biru (sesuai tema) */
            color: white;
            border-radius: 50%;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            z-index: 9999;
            /* Pastikan selalu di paling atas layer */
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.2s;
            border: 2px solid white;
        }

        .fab-refresh:active {
            transform: scale(0.90);
            /* Efek pencet */
            background-color: #2563eb;
        }

        .fab-refresh i {
            font-size: 24px;
        }

        /* Sembunyikan tombol ini jika dibuka di Laptop/PC (Layar Besar) */
        @media (min-width: 992px) {
            .fab-refresh {
                display: none;
            }
        }
    </style>

    <div class="fab-refresh" onclick="window.location.reload();">
        <i class="mdi mdi-refresh"></i>
    </div>
</footer>