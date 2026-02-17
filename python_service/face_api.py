import os
import face_recognition
import psycopg2
import numpy as np
from flask import Flask, request, jsonify
from dotenv import load_dotenv
import json

# Load konfigurasi dari file .env
load_dotenv()

app = Flask(__name__)

# Fungsi untuk koneksi ke Database PostgreSQL
def get_db_connection():
    try:
        conn = psycopg2.connect(
            host=os.getenv('DB_HOST'),
            database=os.getenv('DB_NAME'),
            user=os.getenv('DB_USER'),
            password=os.getenv('DB_PASS'),
            port=os.getenv('DB_PORT')
        )
        return conn
    except Exception as e:
        print(f"Database connection failed: {e}")
        return None

@app.route('/')
def home():
    return "Face Recognition API is Running and Ready!"

# --- ENDPOINT 1: DAFTAR WAJAH (Register) ---
# Dipanggil saat menambah pegawai baru
@app.route('/register_face', methods=['POST'])
def register_face():
    # 1. Cek kelengkapan data
    if 'file' not in request.files:
        return jsonify({'error': 'No file uploaded'}), 400
    
    file = request.files['file']
    employee_id = request.form.get('employee_id')

    if not employee_id:
        return jsonify({'error': 'Employee ID is required'}), 400

    try:
        # 2. Proses Gambar dengan Face Recognition
        # Load gambar langsung dari memory (tidak perlu simpan ke disk dulu)
        image = face_recognition.load_image_file(file)
        
        # Deteksi wajah (Encoding = Mengubah wajah jadi 128 angka unik)
        encodings = face_recognition.face_encodings(image)

        if len(encodings) == 0:
            return jsonify({'error': 'Wajah tidak terdeteksi! Pastikan pencahayaan cukup.'}), 400
        
        if len(encodings) > 1:
            return jsonify({'error': 'Terlalu banyak wajah! Satu foto hanya untuk satu orang.'}), 400

        # Ambil data wajah pertama
        face_encoding = encodings[0].tolist() # Ubah ke List agar bisa jadi JSON

        # 3. Simpan Encoding ke Database PostgreSQL
        conn = get_db_connection()
        if conn is None:
            return jsonify({'error': 'Database error'}), 500

        cur = conn.cursor()
        
        # Update kolom face_embedding milik pegawai tersebut
        cur.execute(
            "UPDATE employees SET face_embedding = %s WHERE id = %s",
            (json.dumps(face_encoding), employee_id)
        )
        
        conn.commit()
        cur.close()
        conn.close()

        return jsonify({'message': 'Wajah berhasil didaftarkan!', 'id': employee_id}), 200

    except Exception as e:
        print(f"Error: {e}")
        return jsonify({'error': str(e)}), 500

# --- ENDPOINT 2: CEK ABSENSI (Recognition) ---
# Dipanggil saat pegawai melakukan absen masuk/pulang
@app.route('/check_face', methods=['POST'])
def check_face():
    if 'file' not in request.files:
        return jsonify({'error': 'No file uploaded'}), 400

    file = request.files['file']

    try:
        # 1. Proses foto dari kamera absen
        unknown_image = face_recognition.load_image_file(file)
        unknown_encodings = face_recognition.face_encodings(unknown_image)

        if len(unknown_encodings) == 0:
            return jsonify({'error': 'Wajah tidak terlihat.'}), 400
            
        unknown_encoding = unknown_encodings[0]

        # 2. Ambil SEMUA data wajah pegawai dari Database
        conn = get_db_connection()
        cur = conn.cursor()
        cur.execute("SELECT id, name, face_embedding FROM employees WHERE face_embedding IS NOT NULL")
        employees = cur.fetchall()
        cur.close()
        conn.close()

        best_match = None
        
        # 3. Bandingkan wajah kamera dengan semua wajah di database
        for emp_id, name, embedding_json in employees:
            # Convert JSON database kembali ke format Numpy Array
            known_encoding = np.array(json.loads(embedding_json))
            
            # Bandingkan! (tolerance 0.5 = cukup ketat, 0.6 = standar)
            matches = face_recognition.compare_faces([known_encoding], unknown_encoding, tolerance=0.5)
            
            if matches[0]:
                best_match = {'id': emp_id, 'name': name}
                break # Ketemu! Berhenti mencari.

        if best_match:
            return jsonify({'match': True, 'employee': best_match}), 200
        else:
            return jsonify({'match': False, 'message': 'Wajah tidak dikenali.'}), 200

    except Exception as e:
        return jsonify({'error': str(e)}), 500

if __name__ == '__main__':
    # Jalankan API di port 5000
    app.run(host='0.0.0.0', port=5000, debug=True)
