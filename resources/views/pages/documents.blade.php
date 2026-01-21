@extends('layout')

@section('content')

<style>
    /* 1. Hero Banner */
    .library-hero {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        padding: 50px 0 80px; /* Giảm padding để banner gọn hơn */
        position: relative;
        margin-bottom: 2rem;
    }
    
    /* Thanh tìm kiếm đơn giản */
    .search-box {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 50px;
        padding: 8px 20px;
        display: flex;
        align-items: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        max-width: 600px;
        margin: 0 auto;
        transition: all 0.3s;
    }
    .search-box:focus-within {
        background: rgba(255, 255, 255, 0.3);
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        border-color: rgba(255, 255, 255, 0.6);
    }
    .search-box input {
        background: transparent; border: none; color: white; flex: 1; padding: 10px; outline: none; font-size: 1rem;
    }
    .search-box input::placeholder { color: rgba(255,255,255,0.8); }
    .search-icon { color: white; font-size: 1.2rem; margin-right: 10px; }

    /* 2. Document Card */
    .doc-section-title {
        font-weight: 800; color: #343a40; position: relative; display: inline-block; margin-bottom: 30px;
        border-bottom: 4px solid #0d6efd; padding-bottom: 5px;
    }

    .doc-card {
        border: 1px solid #f0f0f0;
        border-radius: 12px;
        background: #fff;
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    .doc-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }

    .doc-thumb {
        height: 180px;
        position: relative;
        overflow: hidden;
        border-bottom: 1px solid #eee;
    }
    .doc-thumb img {
        width: 100%; height: 100%; object-fit: cover;
        transition: transform 0.5s;
    }
    .doc-card:hover .doc-thumb img { transform: scale(1.05); }

    /* Badge Loại File */
    .file-badge {
        position: absolute; bottom: 10px; right: 10px;
        background: rgba(255,255,255,0.95);
        padding: 4px 10px; border-radius: 4px;
        font-size: 0.7rem; font-weight: 700;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .icon-pdf { color: #dc3545; }
    .icon-audio { color: #ffc107; }
    .icon-zip { color: #6610f2; }

    .doc-body { padding: 15px; }
    .doc-title { font-weight: 700; font-size: 1rem; margin-bottom: 0.5rem; color: #2c3e50; }
    .doc-desc { font-size: 0.85rem; color: #6c757d; margin-bottom: 1rem; min-height: 40px; }

    .doc-actions { display: flex; gap: 10px; }
    .btn-doc {
        flex: 1; border-radius: 6px; font-size: 0.8rem; font-weight: 600; padding: 6px;
        text-align: center; text-decoration: none; transition: 0.2s;
    }
    .btn-preview { background: #f8f9fa; color: #333; border: 1px solid #eee; }
    .btn-preview:hover { background: #e2e6ea; color: #000; }
    .btn-download { background: #0d6efd; color: white; }
    .btn-download:hover { background: #0b5ed7; color: white; }

    .section-korean .doc-section-title { border-color: #ff6b6b; }
    .section-japanese .doc-section-title { border-color: #20c997; }
</style>

<div class="library-hero">
    <div class="container text-center text-white">
        <h1 class="display-6 fw-bold mb-3">THƯ VIỆN TÀI LIỆU SỐ</h1>
        <p class="lead mb-4 opacity-75 fs-6">Khám phá kho tàng tri thức - Tải về miễn phí</p>
        
        <div class="search-box">
            <i class="fa fa-search search-icon"></i>
            <input type="text" id="docSearchInput" placeholder="Gõ tên tài liệu bạn cần tìm (VD: IELTS, N5)..." autocomplete="off">
        </div>
    </div>
</div>

<div class="container mb-5" id="documentsContainer">
    
    <div class="mb-5 doc-section section-english">
        <h3 class="doc-section-title">Tiếng Anh (IELTS / TOEIC)</h3>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6 search-item">
                <div class="doc-card">
                    <div class="doc-thumb">
                        <img src="{{ asset('images/Nguphaptienganh.jpg') }}" alt="Ngữ pháp">
                        <span class="file-badge"><i class="fa fa-file-pdf icon-pdf"></i> PDF</span>
                    </div>
                    <div class="doc-body">
                        <h5 class="doc-title text-truncate">Ngữ pháp tiếng Anh toàn tập</h5>
                        <p class="doc-desc">Cấu trúc câu, 12 thì cơ bản, bài tập thực hành có đáp án.</p>
                        <div class="doc-actions">
                            <a href="{{ asset('docs/235_7-English-Grammar-in-Use.pdf') }}" target="_blank" class="btn-doc btn-preview"><i class="fa fa-eye"></i> Xem</a>
                            <a href="{{ asset('docs/235_7-English-Grammar-in-Use.pdf') }}" download class="btn-doc btn-download"><i class="fa fa-download"></i> Tải về</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 search-item">
                <div class="doc-card">
                    <div class="doc-thumb">
                        <img src="{{ asset('images/tuvungielts.jpg') }}" alt="Từ vựng">
                        <span class="file-badge"><i class="fa fa-file-pdf icon-pdf"></i> PDF</span>
                    </div>
                    <div class="doc-body">
                        <h5 class="doc-title text-truncate">Từ vựng IELTS theo chủ đề</h5>
                        <p class="doc-desc">Hơn 3000 từ vựng Academic chia theo topic thông dụng nhất.</p>
                        <div class="doc-actions">
                            <a href="{{ asset('docs/vocabulary.pdf') }}" target="_blank" class="btn-doc btn-preview"><i class="fa fa-eye"></i> Xem</a>
                            <a href="{{ asset('docs/vocabulary.pdf') }}" download class="btn-doc btn-download"><i class="fa fa-download"></i> Tải về</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 search-item">
                <div class="doc-card">
                    <div class="doc-thumb">
                        <img src="{{ asset('images/dethithuielts.jpg') }}" alt="Đề thi">
                        <span class="file-badge"><i class="fa fa-file-audio icon-audio"></i> MP3 + PDF</span>
                    </div>
                    <div class="doc-body">
                        <h5 class="doc-title text-truncate">Bộ đề luyện thi IELTS 2025</h5>
                        <p class="doc-desc">Full 4 kỹ năng Nghe - Nói - Đọc - Viết kèm giải chi tiết.</p>
                        <div class="doc-actions">
                            <a href="{{ asset('docs/IELTS_Practice_Tests.pdf') }}" target="_blank" class="btn-doc btn-preview"><i class="fa fa-eye"></i> Xem</a>
                            <a href="{{ asset('docs/IELTS_Practice_Tests.pdf') }}" download class="btn-doc btn-download"><i class="fa fa-download"></i> Tải về</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-5 doc-section section-korean">
        <h3 class="doc-section-title">Tiếng Hàn (TOPIK)</h3>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6 search-item">
                <div class="doc-card">
                    <div class="doc-thumb">
                        <img src="{{ asset('images/nguphaptienghan.jpg') }}" alt="Ngữ pháp">
                        <span class="file-badge"><i class="fa fa-file-pdf icon-pdf"></i> PDF</span>
                    </div>
                    <div class="doc-body">
                        <h5 class="doc-title text-truncate">Ngữ pháp tiếng Hàn Sơ cấp</h5>
                        <p class="doc-desc">Tổng hợp các cấu trúc câu và kính ngữ cơ bản.</p>
                        <div class="doc-actions">
                            <a href="{{ asset('docs/Ngu-phap-so-cap-tieng-han.pdf') }}" target="_blank" class="btn-doc btn-preview"><i class="fa fa-eye"></i> Xem</a>
                            <a href="{{ asset('docs/Ngu-phap-so-cap-tieng-han.pdf') }}" download class="btn-doc btn-download"><i class="fa fa-download"></i> Tải về</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 search-item">
                <div class="doc-card">
                    <div class="doc-thumb">
                        <img src="{{ asset('images/tuvungtienghan.jpg') }}" alt="Từ vựng">
                        <span class="file-badge"><i class="fa fa-file-pdf icon-pdf"></i> PDF</span>
                    </div>
                    <div class="doc-body">
                        <h5 class="doc-title text-truncate">2000 Từ vựng TOPIK I & II</h5>
                        <p class="doc-desc">Sổ tay từ vựng bỏ túi, giúp bạn chinh phục kỳ thi TOPIK dễ dàng.</p>
                        <div class="doc-actions">
                            <a href="{{ asset('docs/TOPIK-I.pdf') }}" target="_blank" class="btn-doc btn-preview"><i class="fa fa-eye"></i> Xem</a>
                            <a href="{{ asset('docs/TOPIK-I.pdf') }}" download class="btn-doc btn-download"><i class="fa fa-download"></i> Tải về</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 search-item">
                <div class="doc-card">
                    <div class="doc-thumb">
                        <img src="{{ asset('images/dethitienghan.jpg') }}" alt="Đề thi">
                        <span class="file-badge"><i class="fa fa-file-archive icon-zip"></i> ZIP</span>
                    </div>
                    <div class="doc-body">
                        <h5 class="doc-title text-truncate">Bộ đề thi TOPIK các năm</h5>
                        <p class="doc-desc">Đề thi thật các kỳ 60-80 kèm file nghe MP3 chất lượng cao.</p>
                        <div class="doc-actions">
                            <a href="{{ asset('docs/De-nghe-TOPIK-II.pdf') }}" target="_blank" class="btn-doc btn-preview"><i class="fa fa-eye"></i> Xem</a>
                            <a href="{{ asset('docs/De-nghe-TOPIK-II.pdf') }}" download class="btn-doc btn-download"><i class="fa fa-download"></i> Tải về</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-5 doc-section section-japanese">
        <h3 class="doc-section-title">Tiếng Nhật (JLPT)</h3>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6 search-item">
                <div class="doc-card">
                    <div class="doc-thumb">
                        <img src="{{ asset('images/nguphaptiengnhat.jpg') }}" alt="Ngữ pháp">
                        <span class="file-badge"><i class="fa fa-file-pdf icon-pdf"></i> PDF</span>
                    </div>
                    <div class="doc-body">
                        <h5 class="doc-title text-truncate">Ngữ pháp N5 - N4</h5>
                        <p class="doc-desc">Giải thích chi tiết mẫu câu trong giáo trình Minna no Nihongo.</p>
                        <div class="doc-actions">
                            <a href="{{ asset('docs/Japanese-for-Young-People.pdf') }}" target="_blank" class="btn-doc btn-preview"><i class="fa fa-eye"></i> Xem</a>
                            <a href="{{ asset('docs/Japanese-for-Young-People.pdf') }}" download class="btn-doc btn-download"><i class="fa fa-download"></i> Tải về</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 search-item">
                <div class="doc-card">
                    <div class="doc-thumb">
                        <img src="{{ asset('images/tuvungtiengnhat.jpg') }}" alt="Từ vựng">
                        <span class="file-badge"><i class="fa fa-file-pdf icon-pdf"></i> PDF</span>
                    </div>
                    <div class="doc-body">
                        <h5 class="doc-title text-truncate">Từ vựng JLPT tổng hợp</h5>
                        <p class="doc-desc">Danh sách Kanji và từ vựng thường gặp trong kỳ thi JLPT N5-N3.</p>
                        <div class="doc-actions">
                            <a href="{{ asset('docs/Collins_Japanese_3000.pdf') }}" target="_blank" class="btn-doc btn-preview"><i class="fa fa-eye"></i> Xem</a>
                            <a href="{{ asset('docs/Collins_Japanese_3000.pdf') }}" download class="btn-doc btn-download"><i class="fa fa-download"></i> Tải về</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 search-item">
                <div class="doc-card">
                    <div class="doc-thumb">
                        <img src="{{ asset('images/dethitiengnhat.jpg') }}" alt="Đề thi">
                        <span class="file-badge"><i class="fa fa-file-pdf icon-pdf"></i> PDF</span>
                    </div>
                    <div class="doc-body">
                        <h5 class="doc-title text-truncate">Đề luyện thi JLPT N5</h5>
                        <p class="doc-desc">Đề thi thử bám sát cấu trúc đề thi thật mới nhất năm 2025.</p>
                        <div class="doc-actions">
                            <a href="{{ asset('docs/N5_12_2021_De_thi.pdf') }}" target="_blank" class="btn-doc btn-preview"><i class="fa fa-eye"></i> Xem</a>
                            <a href="{{ asset('docs/N5_12_2021_De_thi.pdf') }}" download class="btn-doc btn-download"><i class="fa fa-download"></i> Tải về</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="noResult" class="text-center py-5" style="display: none;">
        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="mb-3 opacity-50">
        <h5 class="text-muted">Không tìm thấy tài liệu nào phù hợp.</h5>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('docSearchInput');
        const sections = document.querySelectorAll('.doc-section'); // Các nhóm (Anh, Hàn, Nhật)
        const noResultMsg = document.getElementById('noResult');

        searchInput.addEventListener('input', function() {
            const filter = this.value.toLowerCase().trim();
            let totalVisible = 0;

            sections.forEach(section => {
                const items = section.querySelectorAll('.search-item');
                let hasVisibleItem = false;

                items.forEach(item => {
                    const title = item.querySelector('.doc-title').textContent.toLowerCase();
                    const desc = item.querySelector('.doc-desc').textContent.toLowerCase();
                    
                    // Tìm trong cả Tiêu đề và Mô tả
                    if (title.includes(filter) || desc.includes(filter)) {
                        item.style.display = ''; // Hiện
                        hasVisibleItem = true;
                        totalVisible++;
                    } else {
                        item.style.display = 'none'; // Ẩn
                    }
                });

                // Nếu nhóm này không còn item nào hiện -> Ẩn cả nhóm (Ẩn tiêu đề luôn)
                if (hasVisibleItem) {
                    section.style.display = '';
                } else {
                    section.style.display = 'none';
                }
            });

            // Nếu không tìm thấy gì hết -> Hiện thông báo "Không tìm thấy"
            if (totalVisible === 0) {
                noResultMsg.style.display = 'block';
            } else {
                noResultMsg.style.display = 'none';
            }
        });
    });
</script>

@endsection