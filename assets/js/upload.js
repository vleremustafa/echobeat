// Upload form functionality
document.addEventListener("DOMContentLoaded", () => {
  const fileUploadArea = document.getElementById("fileUploadArea")
  const fileInput = document.getElementById("music_file")
  const uploadForm = document.querySelector(".upload-form")

  // Drag and drop functionality
  fileUploadArea.addEventListener("dragover", (e) => {
    e.preventDefault()
    fileUploadArea.classList.add("dragover")
  })

  fileUploadArea.addEventListener("dragleave", (e) => {
    e.preventDefault()
    fileUploadArea.classList.remove("dragover")
  })

  fileUploadArea.addEventListener("drop", (e) => {
    e.preventDefault()
    fileUploadArea.classList.remove("dragover")

    const files = e.dataTransfer.files
    if (files.length > 0) {
      const file = files[0]
      if (isValidAudioFile(file)) {
        fileInput.files = files
        updateFileDisplay(file)
      } else {
        showNotification("Please select a valid audio file (MP3, WAV, OGG, M4A)", "error")
      }
    }
  })

  // File input change
  fileInput.addEventListener("change", (e) => {
    const file = e.target.files[0]
    if (file) {
      if (isValidAudioFile(file)) {
        updateFileDisplay(file)
      } else {
        showNotification("Please select a valid audio file (MP3, WAV, OGG, M4A)", "error")
        fileInput.value = ""
      }
    }
  })

  // Form submission with progress
  uploadForm.addEventListener("submit", (e) => {
    e.preventDefault()

    const formData = new FormData(uploadForm)
    const submitBtn = uploadForm.querySelector('button[type="submit"]')
    const originalText = submitBtn.textContent

    // Disable form and show loading
    submitBtn.disabled = true
    submitBtn.textContent = "Uploading..."
    uploadForm.classList.add("loading")

    fetch("upload.php", {
      method: "POST",
      body: formData,
    })
      .then((response) => response.text())
      .then((html) => {
        // Parse the response to check for success/error messages
        const parser = new DOMParser()
        const doc = parser.parseFromString(html, "text/html")
        const errorAlert = doc.querySelector(".alert-error")
        const successAlert = doc.querySelector(".alert-success")

        if (successAlert) {
          showNotification("Music uploaded successfully!", "success")
          setTimeout(() => {
            window.location.href = "dashboard.php"
          }, 1500)
        } else if (errorAlert) {
          showNotification(errorAlert.textContent.trim(), "error")
        } else {
          // Reload the page to show any server-side messages
          window.location.reload()
        }
      })
      .catch((error) => {
        console.error("Upload error:", error)
        showNotification("An error occurred during upload", "error")
      })
      .finally(() => {
        // Re-enable form
        submitBtn.disabled = false
        submitBtn.textContent = originalText
        uploadForm.classList.remove("loading")
      })
  })

  function isValidAudioFile(file) {
    const validTypes = ["audio/mp3", "audio/mpeg", "audio/wav", "audio/ogg", "audio/m4a"]
    const validExtensions = [".mp3", ".wav", ".ogg", ".m4a"]

    const hasValidType = validTypes.includes(file.type)
    const hasValidExtension = validExtensions.some((ext) => file.name.toLowerCase().endsWith(ext))

    return hasValidType || hasValidExtension
  }

  function updateFileDisplay(file) {
    const fileText = fileUploadArea.querySelector(".file-upload-text p")
    fileText.textContent = `Selected: ${file.name}`
    fileUploadArea.style.borderColor = "#667eea"
    fileUploadArea.style.background = "#f0f4ff"
  }

  function showNotification(message, type = "info") {
    const notification = document.createElement("div")
    notification.className = `notification notification-${type}`
    notification.textContent = message

    notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 10px;
            color: white;
            font-weight: 500;
            z-index: 10000;
            animation: slideIn 0.3s ease forwards;
            max-width: 300px;
            word-wrap: break-word;
        `

    if (type === "success") {
      notification.style.background = "#4CAF50"
    } else if (type === "error") {
      notification.style.background = "#f44336"
    } else {
      notification.style.background = "#2196F3"
    }

    document.body.appendChild(notification)

    setTimeout(() => {
      notification.style.animation = "slideOut 0.3s ease forwards"
      setTimeout(() => {
        if (notification.parentNode) {
          notification.parentNode.removeChild(notification)
        }
      }, 300)
    }, 3000)
  }
})
