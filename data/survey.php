<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
  .form-control {
    width: 100%;
    padding: 10px 12px;
    font-size: 14px;
    line-height: 1.5;
    color: #1f2937;
    /* abu gelap */
    background-color: #ffffff;
    border: 1px solid #d1d5db;
    /* abu soft */
    border-radius: 6px;
    outline: none;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
    resize: vertical;
    /* textarea bisa di-resize ke bawah */
  }

  /* Fokus */
  .form-control:focus {
    border-color: #2563eb;
    /* biru */
    box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
  }

  /* Placeholder */
  .form-control::placeholder {
    color: #9ca3af;
    font-style: italic;
  }

  /* Disabled */
  .form-control:disabled {
    background-color: #f3f4f6;
    cursor: not-allowed;
  }

  /* Error state (opsional) */
  .form-control.is-invalid {
    border-color: #dc2626;
    box-shadow: 0 0 0 2px rgba(220, 38, 38, 0.15);
  }

  .swal2-container {
    z-index: 99999 !important;
  }

  .modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, .5);
    justify-content: center;
    align-items: center;
    z-index: 99999;
    overflow-y: auto;
    padding: 20px;
  }


  .modal-divider {
    border: none;
    height: 1px;
    margin-bottom: 0px !important;
    background-color: #e5e7eb;
  }


  .modal.show {
    display: flex;
  }

  .modal-content {
    background: #fff;
    /* ✅ WAJIB */
    width: 100%;
    max-width: 420px;
    border-radius: 16px !important;
    padding: 20px;
    max-height: 90vh;
    overflow-y: auto;
  }


  .modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .close {
    cursor: pointer;
    font-size: 24px;
  }

  .question {
    font-weight: bold;
    margin: 5px 0;
    text-align: left;
  }

  .rating {
    display: flex;
    justify-content: center;
    gap: 10px;
    font-size: 36px;
    margin-bottom: 5px;
  }

  .rating span {
    cursor: pointer;
    color: #ccc;
    transition: transform .2s, color .2s;
  }

  .rating span.active {
    color: #facc15;
    transform: scale(1.3);
  }

  .modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 15px;
  }

  .btn-cancel {
    padding: 8px 14px;
    border: 1px solid #ccc;
    background: #fff;
    border-radius: 8px;
  }

  .btn-submit {
    padding: 8px 14px;
    background: #16a34a;
    color: #fff;
    border-radius: 8px;
    border: none;
  }

  /* scrollbar tipis */
  .modal-content::-webkit-scrollbar {
    width: 6px;
  }

  /* track */
  .modal-content::-webkit-scrollbar-track {
    background: transparent;
  }

  /* thumb hijau */
  .modal-content::-webkit-scrollbar-thumb {
    background-color: #2fff7c;
    /* hijau */
    border-radius: 10px;
  }

  /* hover */
  .modal-content::-webkit-scrollbar-thumb:hover {
    background-color: #15803d;
  }
</style>

<!-- PREVIEW SURVEY MODAL -->
<div id="surveyModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <h6 class="surveyTitle" style="font-weight: bold;"></h6>
      <span class="close" onclick="closeSurvey()">×</span>
    </div>
    <hr class="modal-divider">
    <!-- Body -->
    <div class="modal-body" style="margin-top: 0px !important;padding-top: 0px !important;">

      <!-- PERTANYAAN -->
      <div id="surveyBody"></div>

      <!-- KOMENTAR GLOBAL -->
      <div class="mt-4">
        <label style="font-weight:600; font-size:14px;">
          💬 Saran / komentar (opsional)
        </label>
        <textarea
          id="globalComment"
          class="form-control"
          rows="3"
          placeholder="Tulis saran / komentar (opsional)"></textarea>
      </div>

    </div>


    <!-- Footer -->
    <div class="modal-footer">
      <button class="btn-cancel" onclick="closeSurvey()">Batal</button>
      <button class="btn-submit" onclick="submitSurvey()">Kirim 🚀</button>
    </div>

  </div>
</div>
<script>
  /* =========================
   GLOBAL STATE (WAJIB)
========================= */
  let ratings = {};
  let surveyQuestions = [];

  $(document).ready(function() {
    console.log('OK');

    if (!sessionStorage.getItem('survey_checked_daily_report')) {
      cek_survey();
    }
  });

  /* =========================
     CEK SURVEY
  ========================= */
  function cek_survey() {
    let username = '<?= $_SESSION['username'] ?>';
    let apps = 'Daily Productivity Dashboard';
    console.log('NAMA APPS', username);

    $.ajax({
      type: 'GET',
      url: 'https://dashboard.bumitama.co.id/master/api/surveys',
      data: {
        type: 'cek_survey',
        username: username,
        apps: apps
      },
      dataType: 'json',
      success: function(res) {
        console.log('RES:', res);

        if (res && res.status === 'open' && res.data) {
          showSurveyModal(res.data);
        } else {
          sessionStorage.setItem('survey_checked_daily_report', '1');
        }
      },
      error: function(err) {
        console.error('Error:', err);
      }
    });
  }

  /* =========================
     SHOW MODAL + RENDER
  ========================= */
  function showSurveyModal(data) {
    window.currentSurveyId = data.id;

    $('.surveyTitle').text(data.title);

    $('#surveyBody').empty(); // hanya hapus pertanyaan
    $('#globalComment').val(''); // reset komentar

    try {
      surveyQuestions = JSON.parse(data.description);
    } catch (e) {
      console.error('Invalid description JSON', e);
      return;
    }

    ratings = {};

    surveyQuestions.forEach((q, index) => {
      let starsHtml = '';
      for (let i = 1; i <= 5; i++) {
        starsHtml += `<span onclick="setRating(${index}, ${i})">★</span>`;
      }

      $('#surveyBody').append(`
      <div class="">
        <p class="question">${index + 1}. ${q.pertanyaan}</p>

        <div class="rating" data-index="${index}">
          ${starsHtml}
        </div>

        <div class="text-center text-gray-600 text-sm" id="label-${index}">
          Belum memilih rating
        </div>
      </div>
    `);
    });

    $('#surveyModal').addClass('show');
  }

  /* =========================
     SET RATING (GLOBAL)
  ========================= */
  function setRating(questionIndex, star) {
    ratings[questionIndex] = star;

    const ratingEl = document.querySelector(
      `.rating[data-index="${questionIndex}"]`
    );

    if (!ratingEl) return;

    const stars = ratingEl.querySelectorAll('span');
    stars.forEach((el, i) => {
      el.classList.toggle('active', i < star);
    });

    const jawaban =
      surveyQuestions[questionIndex][`jawaban${star}`] || '';

    document.getElementById(`label-${questionIndex}`).textContent = jawaban;
  }

  /* =========================
     SUBMIT SURVEY
  ========================= */
  function submitSurvey() {

    // 1️⃣ VALIDASI: semua pertanyaan harus dijawab
    if (Object.keys(ratings).length !== surveyQuestions.length) {
      Swal.fire(
        'Peringatan',
        'Mohon jawab semua pertanyaan ⭐',
        'warning'
      );
      return;
    }

    // 2️⃣ Ambil nama aplikasi dari URL
    // let pathAfterDomain = window.location.pathname;
    // let segments = pathAfterDomain.split('/');
    // const nama_aplikasi = segments[1] || 'unknown';
    const nama_aplikasi = 'Daily Productivity Dashboard';


    // 3️⃣ Build payload (IDENTIK DENGAN ALPINE)
    const payload = {
      survey_id: window.currentSurveyId, // kita set saat show modal
      nama_aplikasi: nama_aplikasi,
      global_comment: $('#globalComment').val() || '',
      answers: surveyQuestions.map((q, index) => ({
        index: index,
        pertanyaan: q.pertanyaan,
        rating: ratings[index],
        jawaban: q['jawaban' + ratings[index]]
      }))
    };
    console.log('payload', payload);

    // 4️⃣ POST ke API
    fetch('https://dashboard.bumitama.co.id/master/api/surveys_answer.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify(payload)
      })
      .then(async res => {
        const text = await res.text(); // ambil response dulu sebagai text
        let data;
        try {
          data = JSON.parse(text); // coba parse JSON
        } catch {
          throw new Error('Server response bukan JSON. Mungkin server tidak bisa dijangkau dari jaringan ini.');
        }

        if (data.status === 'success') {
          Swal.fire('Sukses', data.message, 'success');
          closeSurvey();
        } else {
          Swal.fire('Gagal', data.message || 'Terjadi kesalahan', 'error');
        }
      })
      .catch(err => {
        console.error(err);
        if (err.message.includes('Server response bukan JSON')) {
          Swal.fire(
            'Error Jaringan / Server',
            'Tidak bisa menghubungi server atau response invalid. Pastikan menggunakan jaringan kantor atau VPN.',
            'error'
          );
        } else if (err instanceof TypeError && err.message === 'Failed to fetch') {
          Swal.fire(
            'Error Jaringan',
            'Server tidak bisa dijangkau. Gunakan jaringan kantor atau VPN.',
            'error'
          );
        } else {
          Swal.fire('Error', err.message, 'error');
        }
      });

  }


  /* =========================
     CLOSE MODAL
  ========================= */
  function closeSurvey() {
    $('#surveyModal').removeClass('show');
  }
</script>