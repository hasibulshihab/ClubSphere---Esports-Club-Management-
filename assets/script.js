// ClubSphere Form Validation

// ---------- LOGIN FORM ----------
const loginForm = document.querySelector(".login-form");

if (loginForm) {
  loginForm.addEventListener("submit", function (event) {
    event.preventDefault();
    clearErrors();

    let username = document.getElementById("username");
    let password = document.getElementById("password");
    let valid = true;

    // Username validation
    if (username.value.trim() === "") {
      showError(username, "usernameError", "Username is required.");
      valid = false;
    } else if (username.value.trim().length < 3) {
      showError(username, "usernameError", "Username must be at least 3 characters.");
      valid = false;
    } else {
      showSuccess(username);
    }

    // Password validation
    if (password.value === "") {
      showError(password, "passwordError", "Password is required.");
      valid = false;
    } else if (password.value.length < 8) {
      showError(password, "passwordError", "Password must be at least 8 characters.");
      valid = false;
    } else {
      showSuccess(password);
    }

    // Success
    if (valid) {
      alert("Input validated. Opening the demo dashboard.");
      loginForm.submit();
    }
  });
}

// ---------- REGISTRATION FORM ----------
const registerForm = document.querySelector(".register-form");

if (registerForm) {
  registerForm.addEventListener("submit", function (event) {
    event.preventDefault();
    clearErrors();

    let username = document.getElementById("username");
    let password = document.getElementById("password");
    let confirmPassword = document.getElementById("confirm-password");
    let email = document.getElementById("email");
    let terms = document.querySelector('input[name="terms"]');

    let valid = true;

    // Username validation
    if (username.value.trim() === "") {
      showError(username, "regUsernameError", "Username is required.");
      valid = false;
    } else if (username.value.trim().length < 3) {
      showError(username, "regUsernameError", "Username must be at least 3 characters.");
      valid = false;
    } else {
      showSuccess(username);
    }

    // Password validation
    if (password.value === "") {
      showError(password, "regPasswordError", "Password is required.");
      valid = false;
    } else if (password.value.length < 8) {
      showError(password, "regPasswordError", "Password must be at least 8 characters.");
      valid = false;
    } else {
      showSuccess(password);
    }

    // Confirm password validation
    if (confirmPassword.value === "") {
      showError(confirmPassword, "confirmPasswordError", "Please confirm your password.");
      valid = false;
    } else if (confirmPassword.value !== password.value) {
      showError(confirmPassword, "confirmPasswordError", "Passwords do not match.");
      valid = false;
    } else {
      showSuccess(confirmPassword);
    }

    // Email validation
    if (email.value.trim() === "") {
      showError(email, "emailError", "Email is required.");
      valid = false;
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
      showError(email, "emailError", "Please enter a valid email address.");
      valid = false;
    } else {
      showSuccess(email);
    }

    // Terms and conditions
    if (!terms.checked) {
      document.getElementById("termsError").innerHTML =
        "You must agree to the terms and conditions.";
      valid = false;
    }

    // Success
    if (valid) {
      registerForm.submit();
    }
  });
}

// Recruitment form validation is attached in the ClubSphere refinement section below.

// ---------- DASHBOARD NAVIGATION ----------
document.querySelectorAll(".dashboard-nav a").forEach(function (link) {
  link.addEventListener("click", function () {
    document.querySelectorAll(".dashboard-nav a").forEach(function (item) {
      item.classList.remove("active");
    });
    this.classList.add("active");
  });
});

// ---------- FUNCTIONS ----------

// Create an error message below the field when needed
function showError(input, errorId, message) {
  input.classList.add("errorBorder");
  input.classList.remove("successBorder");

  let errorElement = document.getElementById(errorId);
  if (!errorElement) {
    errorElement = document.createElement("small");
    errorElement.id = errorId;
    errorElement.className = "validation-error";
    input.parentElement.appendChild(errorElement);
  }
  errorElement.innerHTML = message;
}

// Show success border
function showSuccess(input) {
  input.classList.remove("errorBorder");
  input.classList.add("successBorder");
}

// Clear all errors and borders
function clearErrors() {
  let errors = document.querySelectorAll(".validation-error, #termsError, #rolesError");
  errors.forEach(function (item) {
    item.innerHTML = "";
  });

  let fields = document.querySelectorAll("input, select, textarea");
  fields.forEach(function (field) {
    field.classList.remove("errorBorder");
    field.classList.remove("successBorder");
  });
}

// Expandable row details used by Events, Inventory and Fund.
document.querySelectorAll('[data-detail-toggle]').forEach((button) => {
  button.addEventListener('click', () => {
    const row = document.getElementById(button.dataset.detailToggle);
    if (!row) return;
    row.hidden = !row.hidden;
    button.setAttribute('aria-expanded', String(!row.hidden));
  });
});

// Product-based fund entry: quantity multiplied by unit price.
const fundQuantity = document.getElementById('fundQuantity');
const fundUnitPrice = document.getElementById('fundUnitPrice');
const fundAmount = document.getElementById('fundAmount');
function updateFundTotal() {
  if (!fundQuantity || !fundUnitPrice || !fundAmount) return;
  const quantity = Number(fundQuantity.value || 0);
  const unitPrice = Number(fundUnitPrice.value || 0);
  fundAmount.value = quantity > 0 && unitPrice > 0 ? (quantity * unitPrice).toFixed(2) : '';
}
[fundQuantity, fundUnitPrice].forEach((field) => field && field.addEventListener('input', updateFundTotal));
if (fundQuantity && fundUnitPrice && fundAmount) updateFundTotal();

// Small four-function calculator. Operations are applied without evaluating arbitrary code.
const calcDisplay = document.getElementById('calcDisplay');
if (calcDisplay) {
  let storedValue = null;
  let pendingOperator = null;
  let startNewNumber = true;
  let displayValue = '0';
  const renderCalc = () => { calcDisplay.value = displayValue; };
  const calculate = (left, right, operator) => {
    if (operator === '+') return left + right;
    if (operator === '-') return left - right;
    if (operator === '*') return left * right;
    if (operator === '/') return right === 0 ? NaN : left / right;
    return right;
  };
  document.querySelectorAll('[data-calc]').forEach((key) => key.addEventListener('click', () => {
    const value = key.dataset.calc;
    if (value === 'clear') { storedValue = null; pendingOperator = null; displayValue = '0'; startNewNumber = true; }
    else if (value === 'back') { displayValue = displayValue.length > 1 ? displayValue.slice(0, -1) : '0'; }
    else if (['+', '-', '*', '/'].includes(value)) {
      if (pendingOperator && !startNewNumber) storedValue = calculate(storedValue, Number(displayValue), pendingOperator);
      else storedValue = Number(displayValue);
      pendingOperator = value; displayValue = String(storedValue); startNewNumber = true;
    } else if (value === '=') {
      if (pendingOperator && storedValue !== null) {
        const result = calculate(storedValue, Number(displayValue), pendingOperator);
        displayValue = Number.isFinite(result) ? String(Number(result.toFixed(8))) : 'Error';
        storedValue = null; pendingOperator = null; startNewNumber = true;
      }
    } else if (value === '.') {
      if (startNewNumber) { displayValue = '0.'; startNewNumber = false; }
      else if (!displayValue.includes('.')) displayValue += '.';
    } else {
      if (displayValue === 'Error' || startNewNumber) displayValue = value;
      else displayValue = displayValue === '0' ? value : displayValue + value;
      startNewNumber = false;
    }
    renderCalc();
  }));
}

// Recruitment requires at least one role; native HTML validation handles other fields.
const recruitmentForm = document.getElementById('recruitmentForm');
if (recruitmentForm) recruitmentForm.addEventListener('submit', (event) => {
  if (!recruitmentForm.querySelector('input[name="roles[]"]:checked')) {
    event.preventDefault();
    alert('Select at least one recruitment role.');
  }
});
