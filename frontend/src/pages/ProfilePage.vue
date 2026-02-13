
  <style <style scoped>
  

    /* clean, minimal, airy design — exactly same as previous but adapts */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Inter', sans-serif;
      background: radial-gradient(circle at 10% 30%, #f1f9ff, #e2edf5);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1.5rem;
    }
    #app {
      width: 100%;
      max-width: 650px;
    }
    .reg-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(8px);
      background: #ffffff;
      border-radius: 36px;
      box-shadow: 0 24px 44px -14px rgba(18, 52, 77, 0.14);
      padding: 2.2rem 2.2rem;
      border: 1px solid rgba(164, 202, 218, 0.4);
    }
    h2 {
      font-size: 1.95rem;
      font-weight: 600;
      color: #0e4b64;
      margin-bottom: 0.2rem;
      display: flex;
      gap: 10px;
      letter-spacing: -0.02em;
    }
    h2 i {
      color: #1e8274;
    }
    .sub {
      color: #3f6f89;
      margin-bottom: 1.8rem;
      border-bottom: 2px solid #cde3e9;
      padding-bottom: 0.9rem;
      display: flex;
      justify-content: space-between;
      font-size: 0.95rem;
    }
    .field {
      margin-bottom: 1.6rem;
    }
    label {
      display: flex;
      align-items: center;
      gap: 6px;
      font-size: 0.9rem;
      font-weight: 500;
      color: #145e72;
      margin-bottom: 0.4rem;
    }
    label i {
      width: 18px;
      color: #1d7a6e;
    }
    .req {
      color: #c3513f;
      margin-left: 4px;
    }
    input, select {
      width: 100%;
      padding: 0.9rem 1.3rem;
      font-size: 0.98rem;
      border: 2px solid #d6e5ed;
      border-radius: 26px;
      background: #fbfefe;
      transition: 0.2s;
      outline: none;
      font-family: 'Inter', sans-serif;
    }
    input:focus, select:focus {
      border-color: #1e8d7e;
      background: white;
      box-shadow: 0 8px 16px rgba(37, 131, 116, 0.08);
    }
    .gender-container {
      display: flex;
      gap: 1.8rem;
      background: #f0f7fa;
      padding: 0.7rem 1.4rem;
      border-radius: 40px;
      border: 2px solid #d2e2ea;
      flex-wrap: wrap;
    }
    .gender-item {
      display: flex;
      align-items: center;
      gap: 0.45rem;
      cursor: pointer;
      color: #1f5369;
    }
    .gender-item input[type="radio"] {
      appearance: none;
      width: 1.1rem;
      height: 1.1rem;
      border: 2px solid #8fb1c2;
      border-radius: 50%;
      margin: 0;
      background: white;
      transition: 0.12s;
    }
    .gender-item input[type="radio"]:checked {
      border: 6px solid #1e8d7e;
      background: white;
    }
    .btn-group {
      display: flex;
      gap: 1.2rem;
      margin-top: 2.2rem;
      flex-wrap: wrap;
    }
    .btn {
      padding: 0.9rem 2rem;
      border-radius: 50px;
      font-size: 1.05rem;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 0.8rem;
      border: 2px solid transparent;
      cursor: pointer;
      transition: 0.2s;
      background: white;
      border-color: #b7d3de;
      color: #17576b;
    }
    .btn-primary {
      background: #0b4f61;
      color: white;
      border-color: #0b4f61;
    }
    .btn-primary i {
      color: white;
    }
    .btn-primary:hover {
      background: #1e6e7c;
      border-color: #1e6e7c;
      box-shadow: 0 10px 22px rgba(18, 79, 85, 0.2);
    }
    .btn-secondary:hover {
      background: #e1eef3;
      border-color: #97baca;
    }
    .summary {
      margin-top: 2rem;
      background: #e0f0f2;
      border-radius: 24px;
      padding: 1.4rem 1.6rem;
      border-left: 6px solid #1e8d7e;
    }
    .summary-title {
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 8px;
      color: #135f67;
      letter-spacing: 1px;
      font-size: 0.85rem;
      text-transform: uppercase;
      margin-bottom: 0.8rem;
    }
    .summary-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 0.6rem 1.2rem;
    }
    .summary-item {
      display: flex;
      gap: 0.6rem;
    }
    .summary-label {
      font-weight: 500;
      color: #1a6770;
      min-width: 70px;
    }
    .summary-value {
      font-weight: 500;
      color: #043946;
      word-break: break-word;
    }
    .empty-summary {
      color: #577e8c;
      font-style: italic;
    }
    .footnote {
      margin-top: 1rem;
      color: #7e9dab;
      font-size: 0.7rem;
      text-align: right;
      border-top: 1px dashed #bed6df;
      padding-top: 1rem;
    }
    /* date input custom width */
    input[type="date"] {
      padding-right: 0.8rem;
    }
  </style>

 

<template>
        <div class="reg-card">
          <h2>
            <i class="fas fa-feather"></i> compose registration
          </h2>
          <div class="sub">
            <span><i class="fas fa-code"></i> composition api</span>
            <span style="background: #d2e5ed; padding: 0.2rem 1rem; border-radius: 50px; font-size:0.8rem;">
              <i class="fas fa-circle-info"></i> reactive refs
            </span>
          </div>

          <!-- ========== NAME ========== -->
          <div class="field">
            <label>
              <i class="fas fa-user-circle"></i> full name <span class="req">*</span>
            </label>
            <input 
              type="text" 
              v-model="name" 
              placeholder="Jordan Lee"
              autocomplete="name"
            />
          </div>

          <!-- ========== DATE OF BIRTH ========== -->
          <div class="field">
            <label>
              <i class="fas fa-cake"></i> date of birth <span class="req">*</span>
            </label>
            <input 
              type="date" 
              v-model="dob" 
            />
            <div style="font-size:0.75rem; margin-top:0.3rem; color:#467a8a;" v-if="!dob">
              <i class="fa-regular fa-calendar"></i> pick your birth day
            </div>
          </div>

          <!-- ========== EMAIL ========== -->
          <div class="field">
            <label>
              <i class="fas fa-at"></i> email <span class="req">*</span>
            </label>
            <input 
              type="email" 
              v-model="email" 
              placeholder="hello@example.com"
              autocomplete="email"
            />
          </div>

          <!-- ========== GENDER (RADIO) ========== -->
          <div class="field">
            <label>
              <i class="fas fa-genderless"></i> gender
            </label>
            <div class="gender-container">
              <div v-for="opt in genderOptions" :key="opt" class="gender-item">
                <input 
                  type="radio" 
                  :id="'comp-gender-' + opt" 
                  :value="opt" 
                  v-model="gender" 
                />
                <label :for="'comp-gender-' + opt" style="display:inline; margin:0; font-weight:400;">{{ opt }}</label>
              </div>
            </div>
            <span v-if="!gender" style="font-size:0.75rem; margin-left:0.5rem; color:#4d7e8b;"><i class="fa-regular fa-flag"></i> optional</span>
          </div>

          <!-- ========== BUTTONS ========== -->
          <div class="btn-group">
            <button class="btn btn-primary" @click="submitRegistration">
              <i class="fas fa-paper-plane"></i> register
            </button>
            <button class="btn btn-secondary" @click="clearForm">
              <i class="fas fa-eraser"></i> clear
            </button>
          </div>

          <!-- ========== LIVE SUMMARY (Composition API in action) ========== -->
          <div class="summary">
            <div class="summary-title">
              <i class="fas fa-sync fa-spin" style="--fa-animation-duration: 3s;"></i> live preview · refs updated
            </div>
            <div v-if="hasEnteredData" class="summary-grid">
              <div class="summary-item">
                <span class="summary-label"><i class="fas fa-user"></i> Name:</span>
                <span class="summary-value">{{ name || '—' }}</span>
              </div>
              <div class="summary-item">
                <span class="summary-label"><i class="fas fa-cake"></i> DOB:</span>
                <span class="summary-value">{{ formattedDob }}</span>
              </div>
              <div class="summary-item">
                <span class="summary-label"><i class="fas fa-envelope"></i> Email:</span>
                <span class="summary-value">{{ email || '—' }}</span>
              </div>
              <div class="summary-item">
                <span class="summary-label"><i class="fas fa-venus-mars"></i> Gender:</span>
                <span class="summary-value">{{ gender || '—' }}</span>
              </div>
            </div>
            <div v-else class="empty-summary">
              <i class="fa-regular fa-clipboard"></i>  start typing — data bound via composition api
            </div>
          </div>
          <div class="footnote">
            <i class="fas fa-vuejs"></i> Vue 3 · Composition API (setup)
          </div>
        </div>
</template>

