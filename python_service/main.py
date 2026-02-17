from fastapi import FastAPI, File, UploadFile, Form
import face_recognition
import numpy as np
import json
import io

app = FastAPI()

# Fungsi helper: Membaca gambar dari upload
def load_image_from_upload(file_bytes):
    # Load gambar dari bytes langsung menggunakan face_recognition
    # Ini otomatis convert ke format yang bisa dibaca numpy
    return face_recognition.load_image_file(io.BytesIO(file_bytes))

@app.get("/")
def read_root():
    return {"status": "Service AI Siap", "model": "face_recognition_hog"}

# --- Endpoint 1: Pendaftaran (Register) ---
# Menerima file foto -> Mengembalikan array encoding (kode wajah)
@app.post("/get-encoding")
async def get_face_encoding(file: UploadFile = File(...)):
    try:
        # Baca file gambar
        file_bytes = await file.read()
        image = load_image_from_upload(file_bytes)
        
        # Deteksi wajah (menggunakan HOG karena lebih cepat di CPU)
        # Jika ingin lebih akurat tapi lambat, ganti model='cnn' (butuh GPU/CUDA sebaiknya)
        face_encodings = face_recognition.face_encodings(image)

        if len(face_encodings) == 0:
            return {"status": "error", "message": "Wajah tidak terdeteksi. Pastikan pencahayaan cukup."}
        
        if len(face_encodings) > 1:
            return {"status": "error", "message": "Terdeteksi lebih dari 1 wajah. Harap foto sendiri."}

        # Ambil encoding pertama
        # Convert numpy array ke list python biasa agar bisa jadi JSON
        encoding_list = face_encodings[0].tolist()
        
        return {
            "status": "success", 
            "encoding": encoding_list 
        }

    except Exception as e:
        return {"status": "error", "message": str(e)}

# --- Endpoint 2: Absensi (Compare) ---
# Menerima: Foto Selfie + List Data Wajah Teman (String JSON)
@app.post("/compare")
async def compare_faces(
    file: UploadFile = File(...), 
    known_faces_data: str = Form(...) 
):
    try:
        # 1. Proses foto selfie
        file_bytes = await file.read()
        unknown_image = load_image_from_upload(file_bytes)
        unknown_encodings = face_recognition.face_encodings(unknown_image)

        if len(unknown_encodings) == 0:
            return {"status": "error", "message": "Wajah tidak terdeteksi saat absen."}

        # Ambil wajah pertama di foto selfie
        unknown_encoding_to_check = unknown_encodings[0]

        # 2. Parsing data teman dari Laravel
        # Format JSON harus: [{"id": 1, "name": "Budi", "encoding": [0.12, ...]}, ...]
        try:
            known_faces_list = json.loads(known_faces_data)
        except json.JSONDecodeError:
            return {"status": "error", "message": "Format data wajah dari server salah."}

        if not known_faces_list:
             return {"status": "error", "message": "Belum ada data teman yang terdaftar."}

        # Siapkan array untuk library face_recognition
        known_encodings_array = []
        user_ids = []

        for user in known_faces_list:
            # Pastikan encodingnya list/array angka
            if 'encoding' in user and isinstance(user['encoding'], list):
                known_encodings_array.append(np.array(user['encoding']))
                user_ids.append(user)

        if not known_encodings_array:
             return {"status": "error", "message": "Data encoding teman kosong/rusak."}

        # 3. Bandingkan (Compare)
        # tolerance=0.5 (Makin kecil makin ketat, standar 0.6)
        # Gunakan face_distance untuk mencari yang "paling mirip" (jarak terpendek)
        face_distances = face_recognition.face_distance(known_encodings_array, unknown_encoding_to_check)
        
        # Cari index dengan jarak terpendek (paling mirip)
        best_match_index = np.argmin(face_distances)
        
        # Tentukan ambang batas (threshold) sendiri
        # Jika jarak di bawah 0.5, anggap cocok.
        if face_distances[best_match_index] < 0.5:
            matched_user = user_ids[best_match_index]
            accuracy = (1 - face_distances[best_match_index]) * 100
            return {
                "status": "match",
                "user_data": matched_user,
                "confidence": round(accuracy, 2)
            }
        else:
            return {"status": "no_match", "message": "Wajah tidak dikenali dalam database."}

    except Exception as e:
        return {"status": "error", "message": str(e)}
