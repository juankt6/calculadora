<?php include 'includes/header.php'; ?>

<section>
    <h2 style="text-align:center; margin-bottom: 30px;">Calculadora</h2>
</section>
 <div class="contenedor-calculadora">
    <div class="calculadora">
        <div class="pantalla" id="pantalla">0</div>

        <div class="botones">
            <button class="funcion" onclick="clearScreen()" style="grid-column: span 3;">AC</button>
            <button class="operador" onclick="chooseOperation('/')">÷</button>

            <button class="numero" onclick="appendNumber(7)">7</button>
            <button class="numero" onclick="appendNumber(8)">8</button>
            <button class="numero" onclick="appendNumber(9)">9</button>
            <button class="operador" onclick="chooseOperation('*')">×</button>

            <button class="numero" onclick="appendNumber(4)">4</button>
            <button class="numero" onclick="appendNumber(5)">5</button>
            <button class="numero" onclick="appendNumber(6)">6</button>
            <button class="operador" onclick="chooseOperation('-')">-</button>

            <button class="numero" onclick="appendNumber(1)">1</button>
            <button class="numero" onclick="appendNumber(2)">2</button>
            <button class="numero" onclick="appendNumber(3)">3</button>
            <button class="operador" onclick="chooseOperation('+')">+</button>

            <button class="numero cero" onclick="appendNumber(0)">0</button>
            <button class="numero" onclick="appendNumber('.')">.</button>
            <button class="operador" onclick="calculate()">=</button>
        </div>
        
        
        </div> <a href="index.php" class="btn-regresar">
        &#8592; Volver al Inicio
    </a>

</div> ```
</div>

<script>
    const display = document.getElementById('pantalla');
    let currentInput = '';
    let previousInput = '';
    let operation = null;

    // Agregar número a la pantalla
    function appendNumber(number) {
        if (number === '.' && currentInput.includes('.')) return;
        currentInput = currentInput.toString() + number.toString();
        updateDisplay();
    }

    // Actualizar lo que se ve en la pantalla
    function updateDisplay() {
        display.innerText = currentInput || '0';
    }

    // Limpiar pantalla (AC)
    function clearScreen() {
        currentInput = '';
        previousInput = '';
        operation = null;
        updateDisplay();
    }

    // Elegir operación (+, -, *, /)
    function chooseOperation(op) {
        if (currentInput === '') return;
        if (previousInput !== '') {
            calculate();
        }
        operation = op;
        previousInput = currentInput;
        currentInput = '';
    }

    // Calcular resultado (=)
    function calculate() {
        let calculation;
        const prev = parseFloat(previousInput);
        const current = parseFloat(currentInput);

        if (isNaN(prev) || isNaN(current)) return;

        switch (operation) {
            case '+':
                calculation = prev + current;
                break;
            case '-':
                calculation = prev - current;
                break;
            case '*':
                calculation = prev * current;
                break;
            case '/':
                if (current === 0) {
                    alert("No se puede dividir por cero");
                    return;
                }
                calculation = prev / current;
                break;
            default:
                return;
        }

        currentInput = calculation;
        operation = undefined;
        previousInput = '';
        updateDisplay();
    }
</script>
<?php include 'includes/footer.php'; ?>