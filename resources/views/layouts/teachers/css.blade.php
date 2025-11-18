<style>
        body {
            margin: 0;
            display: flex;
            min-height: 100vh;
            background-color: #f4f7fb;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* ========== SIDEBAR GURU ========== */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #0d6efd, #4895ef);
            color: white;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            padding: 2rem 1rem;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.15);
        }

        .sidebar a {
            display: flex;
            align-items: center;
            color: #fff;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            text-decoration: none;
            transition: .3s;
        }

        .sidebar a:hover {
            background-color: rgba(255, 255, 255, 0.25);
        }

        /* ========== CONTENT WRAPPER ========== */
        .content {
            flex: 1;
            margin-left: 260px;
            padding: 2rem;
        }

        /* ========== HERO / HEADER SECTION ========== */
        .hero {
            background: linear-gradient(to right, #0d6efd, #4895ef);
            color: white;
            border-radius: 15px;
            padding: 3rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        /* ========== ANIMASI & UTILITIES ========== */
        .section {
            display: none;
        }

        .active-section {
            display: block;
            animation: fadeIn .5s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ========== CARD CUSTOM ========== */
        .card-custom {
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,.05);
            transition: .2s;
        }

        .card-custom:hover {
            transform: translateY(-4px);
        }

        /* ========== FOOTER ========== */
        footer {
            text-align: center;
            margin-top: 3rem;
            color: #6c757d;
        }
    </style>
