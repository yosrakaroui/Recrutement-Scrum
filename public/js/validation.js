// Validation des formulaires

function validateEmail(email) {
  const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
  return regex.test(email)
}

function validatePhone(phone) {
  const regex = /^[0-9\s\-+$$$$]{10,}$/
  return regex.test(phone) || phone === ""
}

function validateRequired(value) {
  return value.trim() !== ""
}

// Afficher les erreurs
function showError(elementId, message) {
  const element = document.getElementById(elementId)
  if (element) {
    element.textContent = message
    element.style.display = "block"
  }
}

// Effacer les erreurs
function clearError(elementId) {
  const element = document.getElementById(elementId)
  if (element) {
    element.textContent = ""
    element.style.display = "none"
  }
}
