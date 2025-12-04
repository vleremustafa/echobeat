<div class="music-player" id="musicPlayer" style="display: none;">
    <div class="player-content">
        <div class="player-info">
            <div class="track-info">
                <h4 id="currentTitle">No track selected</h4>
                <p id="currentArtist"></p>
            </div>
        </div>
        
        <div class="player-controls">
            <button id="prevBtn" class="control-btn">⏮</button>
            <button id="playPauseBtn" class="control-btn play-pause">▶</button>
            <button id="nextBtn" class="control-btn">⏭</button>
        </div>
        
        <div class="player-progress">
            <audio id="audioPlayer" preload="metadata">
                <source id="audioSource" src="" type="audio/mpeg">
                Your browser does not support the audio element.
            </audio>
            
            <div class="progress-container">
                <span id="currentTime">0:00</span>
                <div class="progress-bar" id="progressBar">
                    <div class="progress-fill" id="progressFill"></div>
                </div>
                <span id="duration">0:00</span>
            </div>
        </div>
        
        <div class="player-volume">
            <button id="muteBtn" class="control-btn">🔊</button>
            <div class="volume-bar">
                <input type="range" id="volumeSlider" min="0" max="100" value="50">
            </div>
        </div>
    </div>
</div>
