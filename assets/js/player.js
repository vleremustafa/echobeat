class MusicPlayer {
  constructor() {
    this.audio = document.getElementById("audioPlayer")
    this.audioSource = document.getElementById("audioSource")
    this.player = document.getElementById("musicPlayer")
    this.playPauseBtn = document.getElementById("playPauseBtn")
    this.prevBtn = document.getElementById("prevBtn")
    this.nextBtn = document.getElementById("nextBtn")
    this.progressBar = document.getElementById("progressBar")
    this.progressFill = document.getElementById("progressFill")
    this.currentTimeSpan = document.getElementById("currentTime")
    this.durationSpan = document.getElementById("duration")
    this.volumeSlider = document.getElementById("volumeSlider")
    this.muteBtn = document.getElementById("muteBtn")
    this.currentTitle = document.getElementById("currentTitle")
    this.currentArtist = document.getElementById("currentArtist")

    this.currentTrack = null
    this.playlist = []
    this.currentIndex = 0
    this.isPlaying = false
    this.isMuted = false
    this.previousVolume = 50

    this.initializeEventListeners()
    this.loadVolume()
  }

  initializeEventListeners() {
    // Play/Pause button
    this.playPauseBtn.addEventListener("click", () => {
      this.togglePlayPause()
    })

    // Previous/Next buttons
    this.prevBtn.addEventListener("click", () => {
      this.playPrevious()
    })

    this.nextBtn.addEventListener("click", () => {
      this.playNext()
    })

    // Progress bar
    this.progressBar.addEventListener("click", (e) => {
      this.seekTo(e)
    })

    // Volume controls
    this.volumeSlider.addEventListener("input", (e) => {
      this.setVolume(e.target.value)
    })

    this.muteBtn.addEventListener("click", () => {
      this.toggleMute()
    })

    // Audio events
    this.audio.addEventListener("loadedmetadata", () => {
      this.updateDuration()
    })

    this.audio.addEventListener("timeupdate", () => {
      this.updateProgress()
    })

    this.audio.addEventListener("ended", () => {
      this.playNext()
    })

    this.audio.addEventListener("play", () => {
      this.isPlaying = true
      this.playPauseBtn.innerHTML = "⏸"
    })

    this.audio.addEventListener("pause", () => {
      this.isPlaying = false
      this.playPauseBtn.innerHTML = "▶"
    })

    // Keyboard shortcuts
    document.addEventListener("keydown", (e) => {
      if (e.target.tagName.toLowerCase() === "input") return

      switch (e.code) {
        case "Space":
          e.preventDefault()
          this.togglePlayPause()
          break
        case "ArrowLeft":
          e.preventDefault()
          this.playPrevious()
          break
        case "ArrowRight":
          e.preventDefault()
          this.playNext()
          break
      }
    })
  }

  loadTrack(filePath, title, artist, musicId) {
    this.currentTrack = {
      filePath: filePath,
      title: title,
      artist: artist,
      id: musicId,
    }

    this.audioSource.src = filePath
    this.audio.load()

    this.currentTitle.textContent = title
    this.currentArtist.textContent = artist

    this.showPlayer()
    this.trackPlay(musicId)
  }

  showPlayer() {
    this.player.style.display = "block"
    document.body.style.paddingBottom = "120px"
  }

  hidePlayer() {
    this.player.style.display = "none"
    document.body.style.paddingBottom = "0"
  }

  togglePlayPause() {
    if (!this.currentTrack) return

    if (this.isPlaying) {
      this.audio.pause()
    } else {
      this.audio.play().catch((e) => {
        console.error("Error playing audio:", e)
      })
    }
  }

  playPrevious() {
    if (this.playlist.length === 0) return

    this.currentIndex = (this.currentIndex - 1 + this.playlist.length) % this.playlist.length
    const track = this.playlist[this.currentIndex]
    this.loadTrack(track.filePath, track.title, track.artist, track.id)
    this.audio.play()
  }

  playNext() {
    if (this.playlist.length === 0) return

    this.currentIndex = (this.currentIndex + 1) % this.playlist.length
    const track = this.playlist[this.currentIndex]
    this.loadTrack(track.filePath, track.title, track.artist, track.id)
    this.audio.play()
  }

  seekTo(e) {
    if (!this.audio.duration) return

    const rect = this.progressBar.getBoundingClientRect()
    const percent = (e.clientX - rect.left) / rect.width
    const seekTime = percent * this.audio.duration

    this.audio.currentTime = seekTime
  }

  updateProgress() {
    if (!this.audio.duration) return

    const percent = (this.audio.currentTime / this.audio.duration) * 100
    this.progressFill.style.width = percent + "%"

    this.currentTimeSpan.textContent = this.formatTime(this.audio.currentTime)
  }

  updateDuration() {
    this.durationSpan.textContent = this.formatTime(this.audio.duration)
  }

  formatTime(seconds) {
    if (isNaN(seconds)) return "0:00"

    const mins = Math.floor(seconds / 60)
    const secs = Math.floor(seconds % 60)
    return mins + ":" + (secs < 10 ? "0" : "") + secs
  }

  setVolume(volume) {
    this.audio.volume = volume / 100
    this.volumeSlider.value = volume

    if (volume == 0) {
      this.muteBtn.innerHTML = "🔇"
    } else if (volume < 50) {
      this.muteBtn.innerHTML = "🔉"
    } else {
      this.muteBtn.innerHTML = "🔊"
    }

    localStorage.setItem("musicPlayerVolume", volume)
  }

  toggleMute() {
    if (this.isMuted) {
      this.setVolume(this.previousVolume)
      this.isMuted = false
    } else {
      this.previousVolume = this.volumeSlider.value
      this.setVolume(0)
      this.isMuted = true
    }
  }

  loadVolume() {
    const savedVolume = localStorage.getItem("musicPlayerVolume")
    if (savedVolume) {
      this.setVolume(savedVolume)
    } else {
      this.setVolume(50)
    }
  }

  setPlaylist(tracks) {
    this.playlist = tracks
  }

  trackPlay(musicId) {
    // Track play for recent plays
    fetch("api/track_play.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: "music_id=" + encodeURIComponent(musicId),
    }).catch((e) => {
      console.error("Error tracking play:", e)
    })
  }
}

// Initialize player
const musicPlayer = new MusicPlayer()

// Global function to play track (called from PHP)
function playTrack(filePath, title, artist, musicId) {
  musicPlayer.loadTrack(filePath, title, artist, musicId)
  musicPlayer.audio.play().catch((e) => {
    console.error("Error playing audio:", e)
  })
}
