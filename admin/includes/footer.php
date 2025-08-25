<style> 
footer {
  background: linear-gradient(145deg, #0f172a, #1e293b);
  color: #f1f1f1;
  padding: 50px 20px;
  font-size: 14px;
}

.footer-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  gap: 30px;
  max-width: 1200px;
  margin: 0 auto;
}

.footer-column {
  flex: 1;
  min-width: 250px;
}

.footer-column h4 {
  color: #f1c40f;
  margin-bottom: 15px;
  font-size: 16px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  padding-bottom: 8px;
}

.footer-column p,
.footer-column a {
  color: #fff;
  line-height: 1.6;
  text-decoration: none;
}

.footer-column a:hover {
  color: #f1c40f;
  text-decoration: underline;
}

.btn-claim {
  display: inline-block;
  background-color: #f1c40f;
  color: #1e293b;
  padding: 10px 18px;
  border-radius: 6px;
  font-weight: bold;
  text-decoration: none;
  margin-top: 10px;
  transition: all 0.3s ease;
}

.btn-claim:hover {
  background-color: #d4ac0d;
  transform: translateY(-2px);
}

.footer-column img {
  max-width: 100%;
  border-radius: 6px;
}

footer i {
  margin-right: 8px;
  color: #f1c40f;
}

/* Copyright section */
.copyright {
  text-align: center;
  background: #0f172a;
  color: #aaa;
  padding: 16px;
  font-size: 13px;
  border-top: 1px solid rgba(255, 255, 255, 0.05);
}

/* Responsive */
@media (max-width: 768px) {
  .footer-container {
    flex-direction: column;
    gap: 40px;
    text-align: center;
  }
  .footer-column {
    align-items: center;
  }
}
</style>
<footer>
    <div class="footer-container">
        <div class="footer-column">
         <img src="https://hongkongpoolseven.com/wp-content/uploads/2023/10/HONGKONG-NEW.png" width="160" style="margin-bottom: 15px; filter: invert(1) brightness(2);">

            <p>HongkongPools adalah situs resmi live draw dan hasil undian terpercaya dengan hadiah hingga milyaran rupiah setiap harinya.</p>
            <p><i class="fas fa-phone"></i> +852 1234 1788</p>
            <p><i class="fas fa-envelope"></i> <a href="mailto:info@hongkongpools.com">info@hongkongpools.com</a></p>
            <p><i class="fas fa-map-marker-alt"></i> Kowloon Bay, Hong Kong SAR</p>
        </div>
        <div class="footer-column">
            <h4>Main Bertanggung Jawab</h4>
            <p><strong>HongkongPools Corporation</strong> menyediakan layanan undian angka untuk hiburan. Mainlah secara sadar, minimal usia 18 tahun.</p>
            <img src="https://d1ygf46rsya1tb.cloudfront.net/prod/uploads/2022/01/GamCare-logo.jpg" width="100" style="margin: 10px 0;">
            <p>Didukung oleh GamCare. <a href="https://www.gamcare.org.uk">Pelajari Lebih Lanjut</a></p>
        </div>
        <div class="footer-column">
            <h4>Klaim Hadiah Anda</h4>
            <p>Menang hari ini? Pelajari bagaimana klaim hadiah Anda dengan mudah dan aman.</p>
            <a href="#" class="btn-claim">Cara Klaim <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
    <div class="copyright">
    &copy; <?= date("Y") ?> HongkongPools. All rights reserved.
</div>
</footer>

