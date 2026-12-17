// Satu-satunya tempat alamat API ditulis.
// Dibuka dari komputer sendiri: pakai backend lokal. Selain itu: backend production.
const LOCAL_API_URL = 'http://127.0.0.1:8000/api';
const PRODUCTION_API_URL = 'https://flipplay-production.up.railway.app/api';

const isLocal = ['localhost', '127.0.0.1'].includes(window.location.hostname);
const API_BASE_URL = isLocal ? LOCAL_API_URL : PRODUCTION_API_URL;
