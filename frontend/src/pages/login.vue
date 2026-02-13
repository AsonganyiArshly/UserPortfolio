<script setup>
import { ref } from 'vue'

const email = ref('')
const password = ref('')

const handleSubmit = () => {
  // For now, just log the values. You can replace this with an API call.
  console.log('Email:', email.value)
  console.log('Password:', password.value)
}
</script>

<template>
  <div class="login-page">
    <div class="card">
      <h1 class="title">Welcome back</h1>
      <p class="subtitle">Please sign in to continue</p>

      <form class="form" @submit.prevent="handleSubmit">
        <div class="field">
          <label for="email">Email</label>
          <input
            id="email"
            v-model="email"
            type="email"
            placeholder="you@example.com"
            required
          />
        </div>

        <div class="field">
          <label for="password">Password</label>
          <input
            id="password"
            v-model="password"
            type="password"
            placeholder="••••••••"
            required
          />
        </div>

        <button type="submit" class="submit-btn">Sign in</button>
      </form>
    </div>
  </div>
</template>

<style scoped>
.login-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #4f46e5, #7c3aed);
  padding: 16px;
  box-sizing: border-box;
}

.card {
  width: 100%;
  max-width: 400px;
  background: #ffffff;
  border-radius: 16px;
  padding: 32px 28px;
  box-shadow:
    0 20px 25px -5px rgba(15, 23, 42, 0.2),
    0 10px 10px -5px rgba(15, 23, 42, 0.15);
  box-sizing: border-box;
}

.title {
  margin: 0 0 4px;
  font-size: 24px;
  font-weight: 700;
  color: #111827;
  text-align: center;
}

.subtitle {
  margin: 0 0 24px;
  font-size: 14px;
  color: #6b7280;
  text-align: center;
}

.form {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.field {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.field label {
  font-size: 13px;
  font-weight: 600;
  color: #374151;
}

.field input {
  padding: 10px 12px;
  border-radius: 10px;
  border: 1px solid #d1d5db;
  font-size: 14px;
  transition:
    border-color 0.15s ease,
    box-shadow 0.15s ease;
}

.field input:focus {
  outline: none;
  border-color: #4f46e5;
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
}

.submit-btn {
  margin-top: 8px;
  padding: 10px 14px;
  border-radius: 999px;
  border: none;
  background: linear-gradient(135deg, #4f46e5, #7c3aed);
  color: white;
  font-size: 15px;
  font-weight: 600;
  cursor: pointer;
  transition:
    transform 0.1s ease,
    box-shadow 0.1s ease,
    opacity 0.1s ease;
  box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.4);
}

.submit-btn:hover {
  opacity: 0.95;
  transform: translateY(-1px);
}

.submit-btn:active {
  transform: translateY(0);
  box-shadow: 0 5px 10px -3px rgba(79, 70, 229, 0.5);
}

@media (max-width: 480px) {
  .card {
    padding: 24px 20px;
  }
}
</style>
