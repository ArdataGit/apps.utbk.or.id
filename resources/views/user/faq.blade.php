@extends('layouts.Skydash')

@section('content')
<div class="content-wrapper">
  <div class="row">
    <div class="col-md-12 grid-margin stretch-card">
      <div class="card card-border" style="box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);">
        <div class="card-body">
          <h4 class="card-title">FAQ</h4>
          <div class="accordion" id="faqAccordion">

            <!-- Accordion item 1 -->
            <div class="accordion" id="faqAccordion">
  <!-- Pertanyaan 1 -->
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingOne">
      <button class="accordion-button question" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
        <strong>Apakah soal-soal dan materi akan terupdate secara berkala?</strong>
      </button>
    </h2>
    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
      <div class="accordion-body answer">
        Ya betul, soal dan materi akan kami update secara berkala dan bertahap untuk memastikan kualitas soal yang kami buat.
      </div>
    </div>
  </div>

  <!-- Pertanyaan 2 -->
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingTwo">
      <button class="accordion-button question collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
        <strong>Apakah sudah sesuai dengan kisi-kisi yang terbaru?</strong>
      </button>
    </h2>
    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
      <div class="accordion-body answer">
        Betul, tidak hanya kisi-kisi terbaru, tapi juga soal dan materi kami susun spesifik sesuai dengan jenis paketnya, sehingga belajar jadi lebih terarah.
      </div>
    </div>
  </div>

  <!-- Pertanyaan 3 -->
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingThree">
      <button class="accordion-button question collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
        <strong>Siapa saja yang dapat menggunakan platform ini?</strong>
      </button>
    </h2>
    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
      <div class="accordion-body answer">
        Platform ini dapat digunakan oleh siapa saja yang ingin mempersiapkan diri untuk seleksi masuk perguruan tinggi, baik UTBK, ujian Mandiri PTN, maupun seleksi lainnya.
      </div>
    </div>
  </div>

  <!-- Pertanyaan 4 -->
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingFour">
      <button class="accordion-button question collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
        <strong>Apakah bisa diakses kapan saja?</strong>
      </button>
    </h2>
    <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
      <div class="accordion-body answer">
        Bisa. Platform ini berbasis online, sehingga kamu bisa belajar kapan saja dan di mana saja selama memiliki koneksi internet.
      </div>
    </div>
  </div>

  <!-- Pertanyaan 5 -->
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingFive">
      <button class="accordion-button question collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
        <strong>Apakah bisa diakses lewat HP?</strong>
      </button>
    </h2>
    <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#faqAccordion">
      <div class="accordion-body answer">
        Tentu saja. Platform ini sudah responsif dan bisa diakses baik lewat laptop, tablet, maupun smartphone.
      </div>
    </div>
  </div>

  <!-- Pertanyaan 6 -->
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingSix">
      <button class="accordion-button question collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
        <strong>Apakah tersedia pembahasan atau kunci jawaban?</strong>
      </button>
    </h2>
    <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#faqAccordion">
      <div class="accordion-body answer">
        Ya, untuk paket yang mendukung fitur pembahasan, setelah mengerjakan tryout kamu dapat melihat kunci jawaban serta pembahasan untuk membantu pemahaman.
      </div>
    </div>
  </div>

  <!-- Pertanyaan 7 -->
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingSeven">
      <button class="accordion-button question collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
        <strong>Apakah hasil tryout bisa disimpan?</strong>
      </button>
    </h2>
    <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven" data-bs-parent="#faqAccordion">
      <div class="accordion-body answer">
        Bisa. Semua hasil tryout akan tersimpan di akun masing-masing sehingga kamu bisa memantau perkembangan skor dari waktu ke waktu.
      </div>
    </div>
  </div>

  <!-- Pertanyaan 8 -->
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingEight">
      <button class="accordion-button question collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
        <strong>Bagaimana cara melakukan pembayaran untuk paket berbayar?</strong>
      </button>
    </h2>
    <div id="collapseEight" class="accordion-collapse collapse" aria-labelledby="headingEight" data-bs-parent="#faqAccordion">
      <div class="accordion-body answer">
        Pembayaran dapat dilakukan dengan berbagai metode, seperti transfer bank, e-wallet, atau metode lain yang tersedia di platform.
      </div>
    </div>
  </div>

  <!-- Pertanyaan 9 -->
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingNine">
      <button class="accordion-button question collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false" aria-controls="collapseNine">
        <strong>Apakah pembayaran aman?</strong>
      </button>
    </h2>
    <div id="collapseNine" class="accordion-collapse collapse" aria-labelledby="headingNine" data-bs-parent="#faqAccordion">
      <div class="accordion-body answer">
        Aman. Sistem pembayaran kami telah menggunakan jalur yang aman dan terenkripsi untuk melindungi data pengguna.
      </div>
    </div>
  </div>

  <!-- Pertanyaan 10 -->
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingTen">
      <button class="accordion-button question collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTen" aria-expanded="false" aria-controls="collapseTen">
        <strong>Apakah tryout bisa dikerjakan berulang kali?</strong>
      </button>
    </h2>
    <div id="collapseTen" class="accordion-collapse collapse" aria-labelledby="headingTen" data-bs-parent="#faqAccordion">
      <div class="accordion-body answer">
        Bisa. Tryout dapat dikerjakan berulang kali tanpa batas.
      </div>
    </div>
  </div>

            <!-- Tambahkan lebih banyak accordion item sesuai kebutuhan -->

          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('styles')
<style>
  .question {
    background-color: #007bff; /* Warna background untuk pertanyaan */
    color: white; /* Warna teks untuk pertanyaan */
  }
  .answer {
    background-color: #f8f9fa; /* Warna background untuk jawaban */
  }
  .accordion-button:not(.collapsed) {
    color: white;
    background-color: #0062cc; /* Warna background untuk pertanyaan ketika accordion dibuka */
    box-shadow: inset 0 -1px 0 rgba(0,0,0,.125);
  }
</style>
@endsection
