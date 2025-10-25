<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historia Clínica General Integral Individual</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            width: 800px;
            margin: 0 auto;
            background-color: #fff;
            padding: 30px;
            border: 1px solid #ddd;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .header img {
            max-height: 50px;
        }
        .header .title {
            text-align: center;
            flex-grow: 1;
        }
        .header .title h3 {
            margin: 0;
            font-size: 1.2em;
        }
        .header .title p {
            margin: 5px 0 0;
            font-size: 0.9em;
            color: #555;
        }
        .header .model {
            font-weight: bold;
            font-size: 1em;
        }
        .form-section {
            margin-bottom: 20px;
        }
        .form-section h4 {
            margin-top: 0;
            margin-bottom: 10px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
            text-align: left; /* Alineado a la izquierda para "Examen Físico" */
        }
        .form-row {
            display: flex;
            align-items: center; /* Alineación por defecto para la mayoría de las filas */
            margin-bottom: 10px;
        }
        .form-row.align-top { /* Clase para alinear arriba en multiline inputs */
            align-items: flex-start;
        }
        .form-row label {
            width: 180px; /* Ancho ajustado para las etiquetas */
            flex-shrink: 0;
            font-size: 0.9em;
            padding-top: 8px; /* Para alinear con el inicio del texto en los inputs */
        }
        .form-row input[type="text"],
        .form-row input[type="date"],
        .form-row textarea {
            flex-grow: 1;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 0.9em;
            box-sizing: border-box; /* Incluye padding y borde en el ancho/alto total */
        }
        .form-row input[type="text"].short {
            width: 80px;
            flex-grow: 0;
        }
        .form-row .date-input {
            display: flex;
            align-items: center;
            flex-grow: 1;
        }
        .form-row .date-input input {
            width: 40px;
            text-align: center;
            margin-right: 5px;
            flex-grow: 0;
        }
        .form-row .date-input span {
            margin-right: 5px;
        }
        /* Estilos específicos para la sección de Consulta */
        .consultation-section label {
            width: 150px;
        }
        .consultation-section .large-text-input {
            width: 100%;
            height: 20px; /* Altura de una sola línea */
            margin-bottom: 5px; /* Espacio entre líneas */
        }
        /* Estilos específicos para la sección de Examen Físico */
        .physical-exam-section h4 {
            text-align: left;
        }
        .physical-exam-section label {
            width: 180px;
        }
        .physical-exam-section .short-input {
            width: 100px;
            flex-grow: 0;
        }
        .physical-exam-section .medium-input {
            width: 150px;
            flex-grow: 0;
        }
        .physical-exam-section textarea {
            height: 30px; /* Altura por defecto para textareas */
            resize: vertical; /* Permite redimensionar verticalmente */
        }
        .physical-exam-section .large-textarea {
            height: 60px; /* Altura específica para 'Exámenes Complementarios' */
        }
        .physical-exam-section .medium-textarea {
            height: 40px; /* Altura específica para 'Impresión Diagnóstica' y 'Conducta a seguir' */
        }
        .notes {
            margin-top: 30px;
            border-top: 1px solid #eee;
            padding-top: 10px;
            font-size: 0.8em;
            color: #666;
        }
        .notes p {
            margin: 5px 0;
        }
        .right-align {
            text-align: right;
            width: 100%;
        }
        .no-wrap {
            white-space: nowrap;
        }
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }
        .signature-section > div {
            flex: 1;
            margin-right: 20px;
        }
        .signature-section > div:last-child {
            margin-right: 0;
        }
        .signature-section label {
            display: block;
            margin-bottom: 5px;
            font-size: 0.9em;
        }
        .signature-section input[type="text"] {
            border: none;
            border-bottom: 1px solid #000;
            width: 100%;
            padding: 5px 0;
            font-size: 0.9em;
        }
        .next-consultation {
            margin-top: 15px;
        }
        .next-consultation label {
            width: 180px;
            flex-shrink: 0;
            font-size: 0.9em;
        }
        .next-consultation input[type="date"] {
            width: 200px;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="left-logo">
                <img src="https://via.placeholder.com/150x50?text=Gobierno+Bolivariano" alt="Gobierno Bolivariano de Venezuela">
            </div>
            <div class="title">
                <h3>República Bolivariana de Venezuela</h3>
                <h3>Misión Médica Cubana</h3>
                <p>Fundación Misión Barrio Adentro</p>
            </div>
            <div class="right-logo">
                <img src="https://via.placeholder.com/100x100?text=Barrio+Adentro" alt="Barrio Adentro Logo">
            </div>
        </div>

        <div class="header">
            <div class="no-wrap">HISTORIA CLÍNICA GENERAL</div>
            <div class="right-align">MODELO 18-01</div>
        </div>
        <div class="header">
            <div class="no-wrap">INTEGRAL INDIVIDUAL</div>
            <div class="right-align">No. de H. Clínica: <input type="text" id="historiaClinicaNo" style="width: 150px; border: none; border-bottom: 1px solid #000;"></div>
        </div>

        <form action="#" method="POST"> <div class="form-section">
                <div class="form-row">
                    <label for="nombre">Nombre y apellidos:</label>
                    <input type="text" id="nombre" name="nombre">
                </div>
                <div class="form-row">
                    <label for="edad">Edad:</label>
                    <input type="text" id="edad" name="edad" class="short">
                    <label for="sexo" style="width: 50px; margin-left: 20px;">Sexo:</label>
                    <input type="text" id="sexo" name="sexo" class="short">
                    <label for="fechaNacimiento" style="width: 150px; margin-left: 20px;">Fecha de Nacimiento:</label>
                    <div class="date-input">
                        <input type="text" maxlength="2" placeholder="DD" name="fecha_nacimiento_dd"><span>/</span>
                        <input type="text" maxlength="2" placeholder="MM" name="fecha_nacimiento_mm"><span>/</span>
                        <input type="text" maxlength="4" placeholder="AAAA" name="fecha_nacimiento_aaaa">
                    </div>
                </div>
                <div class="form-row">
                    <label for="direccion">Dirección Particular:</label>
                    <input type="text" id="direccion" name="direccion">
                </div>
                <div class="form-row">
                    <label for="estado">Estado:</label>
                    <input type="text" id="estado" name="estado">
                    <label for="municipio" style="width: 100px; margin-left: 20px;">Municipio:</label>
                    <input type="text" id="municipio" name="municipio">
                </div>
                <div class="form-row">
                    <label for="asic">ASIC:</label>
                    <input type="text" id="asic" name="asic">
                    <label for="consultorio" style="width: 100px; margin-left: 20px;">Consultorio:</label>
                    <input type="text" id="consultorio" name="consultorio">
                </div>
                <div class="form-row">
                    <label for="app">A.P.P:</label>
                    <input type="text" id="app" name="app">
                </div>
                <div class="form-row">
                    <label for="apf">A.P.F:</label>
                    <input type="text" id="apf" name="apf">
                </div>
            </div>

            <div class="form-section consultation-section">
                <h4 style="text-align: center;">CONSULTA</h4>
                <div class="form-row">
                    <label for="fechaConsulta">Fecha:</label>
                    <div class="date-input">
                        <input type="text" maxlength="2" placeholder="DD" name="fecha_consulta_dd"><span>/</span>
                        <input type="text" maxlength="2" placeholder="MM" name="fecha_consulta_mm"><span>/</span>
                        <input type="text" maxlength="4" placeholder="AAAA" name="fecha_consulta_aaaa">
                    </div>
                    <label for="horaComienzo" style="width: 150px; margin-left: 20px;">Hora de comienzo:</label>
                    <input type="text" id="horaComienzo" name="hora_comienzo" class="short" style="width: 80px;">
                </div>
                <div class="form-row">
                    <label for="motivoConsulta">Motivo de Consulta:</label>
                    <input type="text" id="motivoConsulta" name="motivo_consulta" class="large-text-input">
                </div>
                <div class="form-row">
                    <label for="hea">H.E.A:</label>
                    <input type="text" id="hea1" name="hea_1" class="large-text-input">
                </div>
                <div class="form-row">
                    <label></label> <input type="text" id="hea2" name="hea_2" class="large-text-input">
                </div>
                <div class="form-row">
                    <label></label>
                    <input type="text" id="hea3" name="hea_3" class="large-text-input">
                </div>
                <div class="form-row">
                    <label></label>
                    <input type="text" id="hea4" name="hea_4" class="large-text-input">
                </div>
                <div class="form-row">
                    <label></label>
                    <input type="text" id="hea5" name="hea_5" class="large-text-input">
                </div>
            </div>

            <div class="form-section physical-exam-section">
                <h4>Examen Físico:</h4>
                <div class="form-row">
                    <label for="peso">Peso: (Kg)</label>
                    <input type="text" id="peso" name="peso" class="short-input">
                    <label for="talla" style="margin-left: 20px;">Talla: (cm)</label>
                    <input type="text" id="talla" name="talla" class="short-input">
                    <label for="estadoNutricional" style="margin-left: 20px;">Estado Nutricional:</label>
                    <input type="text" id="estadoNutricional" name="estado_nutricional" class="medium-input">
                </div>
                <div class="form-row align-top">
                    <label for="pielMucosas">Piel y Mucosas:</label>
                    <textarea id="pielMucosas" name="piel_mucosas"></textarea>
                </div>
                <div class="form-row align-top">
                    <label for="tcs">T.C.S:</label>
                    <textarea id="tcs" name="tcs"></textarea>
                </div>
                <div class="form-row align-top">
                    <label for="aparatoRespiratorio">Aparato Respiratorio:</label>
                    <textarea id="aparatoRespiratorio" name="aparato_respiratorio"></textarea>
                </div>
                <div class="form-row align-top">
                    <label for="aparatoCardiovascular">Aparato Cardiovascular:</label>
                    <textarea id="aparatoCardiovascular" name="aparato_cardiovascular"></textarea>
                </div>
                <div class="form-row align-top">
                    <label for="abdomen">Abdomen:</label>
                    <textarea id="abdomen" name="abdomen"></textarea>
                </div>
                <div class="form-row align-top">
                    <label for="snc">S. N. C.:</label>
                    <textarea id="snc" name="snc"></textarea>
                </div>
                <div class="form-row align-top">
                    <label for="examenesComplementarios">Exámenes Complementarios:</label>
                    <textarea id="examenesComplementarios" name="examenes_complementarios" class="large-textarea"></textarea>
                </div>
                <div class="form-row align-top">
                    <label for="impresionDiagnostica">Impresión Diagnóstica:</label>
                    <textarea id="impresionDiagnostica" name="impresion_diagnostica" class="medium-textarea"></textarea>
                </div>
                <div class="form-row align-top">
                    <label for="conductaSeguir">Conducta a seguir:</label>
                    <textarea id="conductaSeguir" name="conducta_seguir" class="medium-textarea"></textarea>
                </div>
                <div class="signature-section">
                    <div>
                        <label for="firmaMedico">Firma y sello del médico:</label>
                        <input type="text" id="firmaMedico" name="firma_medico">
                    </div>
                    <div>
                        <label for="horarioCulminacion">Horario de culminación:</label>
                        <input type="text" id="horarioCulminacion" name="horario_culminacion">
                    </div>
                </div>
                <div class="form-row next-consultation">
                    <label for="proximaConsulta">Próxima Consulta:</label>
                    <input type="date" id="proximaConsulta" name="proxima_consulta">
                </div>
            </div>

            </form>

        <div class="notes">
            <p>ASIC: Área de Salud Integral Comunitaria</p>
            <p>HEA: Historia de la Enfermedad Actual</p>
            <p>APP: Antecedentes Patológicos Personales.</p>
            <p>APF: Antecedentes Patológicos Familiares</p>
            <p>TCN: Tejido celular subcutáneo.</p>
            <p>SNC: Sistema nervioso central</p>
        </div>
    </div>
</body>
</html>