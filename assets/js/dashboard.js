// Dashboard functionality
document.addEventListener("DOMContentLoaded", () => {
  // Delete track functionality
  window.deleteTrack = (musicId) => {
    if (!confirm("Are you sure you want to delete this track?")) {
      return
    }

    const musicCard = document.querySelector(`[data-id="${musicId}"]`)
    if (musicCard) {
      musicCard.classList.add("loading")
    }

    fetch("api/delete_music.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: "music_id=" + encodeURIComponent(musicId),
    })
      .then((response) => response.text())
      .then((data) => {
        const [status, message] = data.split(":", 2)

        if (status === "success") {
          if (musicCard) {
            musicCard.style.animation = "fadeOut 0.3s ease forwards"
            setTimeout(() => {
              musicCard.remove()

              // Check if grid is empty
              const musicGrid = document.getElementById("musicGrid")
              if (musicGrid && musicGrid.children.length === 0) {
                location.reload()
              }
            }, 300)
          }

          showNotification("Track deleted successfully", "success")
        } else {
          if (musicCard) {
            musicCard.classList.remove("loading")
          }
          showNotification(message || "Failed to delete track", "error")
        }
      })
      .catch((error) => {
        console.error("Error:", error)
        if (musicCard) {
          musicCard.classList.remove("loading")
        }
        showNotification("An error occurred while deleting the track", "error")
      })
  }

  // Collect all tracks for playlist
  const musicCards = document.querySelectorAll(".music-card")
  const playlist = Array.from(musicCards)
    .map((card) => {
      const playBtn = card.querySelector(".btn-play")
      if (playBtn) {
        const onclick = playBtn.getAttribute("onclick")
        const matches = onclick.match(/playTrack$$'([^']+)',\s*'([^']+)',\s*'([^']+)',\s*(\d+)$$/)
        if (matches) {
          return {
            filePath: matches[1],
            title: matches[2],
            artist: matches[3],
            id: Number.parseInt(matches[4]),
          }
        }
      }
      return null
    })
    .filter((track) => track !== null)

  // Assuming musicPlayer is defined elsewhere, likely in another included script
  if (typeof musicPlayer !== "undefined" && playlist.length > 0) {
    musicPlayer.setPlaylist(playlist)
  }
})

// Notification system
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

// Add CSS animations for notifications
const style = document.createElement("style")
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
    
    @keyframes fadeOut {
        from { opacity: 1; transform: scale(1); }
        to { opacity: 0; transform: scale(0.8); }
    }
`
document.head.appendChild(style)
