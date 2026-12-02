<style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f7f8fa;
            color: #192236;
        }

        /* NAVBAR */

        .navbar {
            background: white;
            height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 4%;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .logo {
            font-size: 27px;
            font-weight: bold;
            color: #192236;
        }

        .logo span {
            color: #f47721;
        }

        .nav-links {
            display: flex;
            gap: 35px;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-size: 16px;
        }

        .nav-links a:hover {
            color: #f47721;
        }

        .btn-logout {
            background: #ff9418;
            color: #192236;
            border: none;
            padding: 13px 23px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 15px;
        }

        /* CONTENEDOR */

        .container {
            max-width: 1250px;
            margin: 55px auto;
            padding: 0 25px;
        }

        /* BIENVENIDA */

        .welcome {
            margin-bottom: 35px;
        }

        .welcome small {
            color: #f47721;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .welcome h1 {
            font-size: 36px;
            margin: 12px 0;
        }

        .welcome p {
            color: #737987;
            font-size: 16px;
        }

        /* TARJETA PRINCIPAL */

        .profile-header {
            background: white;
            padding: 30px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 5px 25px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            border-left: 5px solid #f47721;
        }

        .company-info h2 {
            font-size: 25px;
            margin-bottom: 10px;
        }

        .company-info p {
            color: #737987;
        }

        .company-type {
            display: inline-block;
            margin-top: 15px;
            padding: 8px 15px;
            border-radius: 20px;
            background: #fff1e4;
            color: #e87519;
            font-size: 13px;
            font-weight: bold;
        }

        .btn-edit {
            background: #192236;
            color: white;
            padding: 13px 22px;
            border-radius: 9px;
            border: none;
            cursor: pointer;
        }

        .btn-edit:hover {
            background: #f47721;
            color: white;
        }

        /* SECCIONES */

        .section-title {
            font-size: 23px;
            margin-bottom: 20px;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
            margin-bottom: 35px;
        }

        .info-card {
            background: white;
            padding: 25px;
            border-radius: 13px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.04);
            transition: 0.2s;
        }

        .info-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 22px rgba(0,0,0,0.08);
        }

        .info-card small {
            color: #888e99;
            font-size: 14px;
        }

        .info-card h3 {
            margin-top: 10px;
            font-size: 18px;
            color: #192236;
        }

        .info-icon {
            width: 40px;
            height: 40px;
            background: #fff1e4;
            color: #f47721;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 19px;
            margin-bottom: 15px;
        }

        /* ENCABEZADOS DE SECCIÓN */

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-header .section-title {
            margin-bottom: 0;
        }

        .btn-section-edit {
            background: #192236;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-section-edit:hover {
            background: #f47721;
        }

        /* FORMULARIOS DE EDICIÓN */

        .edit-form {
            background: white;
            padding: 25px;
            border-radius: 13px;
            margin-bottom: 35px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.04);
        }

        .edit-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .edit-field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .edit-field label {
            font-size: 14px;
            font-weight: bold;
            color: #192236;
        }

        /* ASTERISCO DE CAMPO OBLIGATORIO */

        .required-mark {
            color: #dc3545;
            font-weight: bold;
            font-size: 16px;
        }

        .edit-field input,
        .edit-field select,
        .edit-field textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }

        .edit-field textarea {
            min-height: 100px;
            resize: vertical;
        }

        .edit-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 25px;
        }

        .btn-save {
            background: #198754;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-cancel {
            background: #e5e7eb;
            color: #192236;
            border: none;
            padding: 11px 20px;
            border-radius: 8px;
            cursor: pointer;
        }

        .alert-success {
            background: #d1e7dd;
            color: #0f5132;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .alert-error {
            background: #f8d7da;
            color: #842029;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        @media (max-width: 768px) {
            .edit-grid {
                grid-template-columns: 1fr;
            }

            .section-header {
                gap: 15px;
                flex-wrap: wrap;
            }
        }

        /* PIE */

        .footer {
            text-align: center;
            padding: 25px;
            color: #888;
            font-size: 14px;
            background: white;
            margin-top: 60px;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {

            .navbar {
                height: auto;
                padding: 20px;
                flex-wrap: wrap;
                gap: 20px;
            }

            .nav-links {
                order: 3;
                width: 100%;
                justify-content: center;
                gap: 15px;
                flex-wrap: wrap;
            }

            .welcome h1 {
                font-size: 27px;
            }

            .profile-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }

            .profile-grid {
                grid-template-columns: 1fr;
            }

            .btn-edit {
                width: 100%;
            }
        }

    </style>
