<style>
            .login-card {
                width: 500px;
            }

            .subtitulo {
                text-align: center;
                color: #666;
                margin-bottom: 25px;
            }

            .campo {
                margin-bottom: 20px;
            }

            .campo label {
                display: block;
                margin-bottom: 8px;
                color: #172033;
                font-weight: bold;
            }

            .campo select,
            .campo input {
                width: 100%;
                padding: 14px;
                border: 1px solid #ddd;
                border-radius: 8px;
                font-size: 15px;
            }

            .campo input:focus,
            .campo select:focus {
                outline: none;
                border-color: #FF991C;
            }

            .oculto {
                display: none;
            }
            .campos-fila {
                display: flex;
                gap: 15px;
                align-items: flex-start;
            }

            .campos-fila .campo {
                flex: 1;
                min-width: 0;
            }

            .campos-fila .campo select {
                width: 100%;
            }

            @media (max-width: 600px) {
                .campos-fila {
                    flex-direction: column;
                    gap: 0;
                }

                .campos-fila .campo {
                    width: 100%;
                }
            }
        </style>