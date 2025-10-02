import axios from 'axios';

const API_BASE_URL = 'http://127.0.0.1:8000/api';

class AuthService {
  async login(email, password) {
    try {
      const response = await axios.post(`${API_BASE_URL}/login_check`, {
        username: email,
        password: password
      });

      const token = response.data.token;

      // Get user info with the token
      const userResponse = await axios.get(`${API_BASE_URL}/users`, {
        headers: {
          'Authorization': `Bearer ${token}`
        }
      });

      // Find the user that matches the email
      const users = userResponse.data.member || userResponse.data['hydra:member'];
      const user = users.find(u => u.email === email);

      return {
        token: token,
        user: user
      };
    } catch (error) {
      if (error.response && error.response.status === 401) {
        throw new Error('Email ou mot de passe incorrect');
      }
      throw new Error('Erreur de connexion au serveur');
    }
  }

  async refreshToken(token) {
    try {
      // In a real app, you might have a refresh endpoint
      // For now, we'll just validate the existing token
      const response = await axios.get(`${API_BASE_URL}/users`, {
        headers: {
          'Authorization': `Bearer ${token}`
        }
      });
      return token;
    } catch (error) {
      throw new Error('Token expiré');
    }
  }
}

export default new AuthService();