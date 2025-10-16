<?php $this->load->view('app/base/header'); ?>

<style>
    .main-panel {
        margin-top: 80px;
        padding: 20px;
    }

    .child-class {
        display: block;
        width: 100%;
        height: 180px;
        overflow: hidden;
        border-radius: 4px 4px 0 0;
        background-size: cover;
        background-position: center;
    }

    .tag-badge {
        display: inline-block;
        background: #e9ecef;
        color: #333;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 0.75rem;
        margin-right: 4px;
        text-decoration: none;
        transition: 0.2s;
    }

    .tag-badge:hover {
        background: #007bff;
        color: #fff;
    }

    .comment-user {
        font-weight: bold;
        font-size: 0.9rem;
    }

    .comment-date {
        font-size: 0.75rem;
        color: gray;
    }

    .like-btn {
        cursor: pointer;
        color: #888;
        transition: 0.2s;
    }

    .like-btn.liked {
        color: #007bff;
    }

    .comment {
        border-bottom: 1px solid #eee;
        padding-bottom: 6px;
        margin-bottom: 8px;
    }

    .pdf-grid-row {
        row-gap: 20px !important;
        column-gap: 20px !important;
    }

    .pdf-container {
        padding-bottom: 40px;
    }

    .comment-box {
        background: #f9f9f9;
        border-radius: 8px;
        padding: 10px 12px;
        margin-bottom: 8px;
    }

    .reply-box {
        background: #fdfdfd;
        border-left: 2px solid #007bff33;
        padding: 8px 12px;
        margin-top: 6px;
        border-radius: 6px;
    }

    .reply-form {
        margin-top: 8px;
        margin-left: 30px;
        display: none;
    }

    .comment-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .comment-footer {
        display: flex;
        justify-content: flex-start;
        align-items: center;
        margin-top: 4px;
    }

    .comment-footer button {
        font-size: 13px;
        padding: 0;
        border: none;
        background: none;
        color: #007bff;
    }
</style>

<div class="main-panel">
    <div class="pdf-container">
        <div class="panel-header bg-primary-gradient rounded-bottom shadow-sm">
            <div class="page-inner py-3">
                <h2 class="text-white fw-bold">Daftar File Infografis (PDF)</h2>
                <h5 class="text-white op-7 mb-2">Data semua file PDF yang sudah diunggah</h5>
            </div>
        </div>

        <!-- Filter -->
        <div class="d-flex align-items-center justify-content-start mt-3 mb-4" style="gap: 16px; flex-wrap: wrap;">
            <div class="card p-3 shadow-sm" style="flex:1; min-width:250px; max-width:300px;">
                <form id="pdfSearchForm" method="get" action="<?= base_url('app/pdf_new'); ?>" class="d-flex mb-0">
                    <input type="text" name="search" class="form-control me-2" placeholder="Cari judul atau tag..."
                        value="<?= htmlspecialchars($this->input->get('search')) ?>">
                    <button class="btn btn-primary px-3" type="submit"><i class="fa fa-search me-1"></i>Cari</button>
                </form>
            </div>

            <div class="card p-3 shadow-sm flex-grow-1" style="max-width: 300px;">
                <form id="pdfFilterForm" method="get" action="<?= base_url('app/pdf_new'); ?>">
                    <select name="search" class="form-control" onchange="this.form.submit()">
                        <option value="">Semua Tags</option>
                        <?php foreach ($tags_list as $tag): ?>
                            <option value="<?= htmlspecialchars($tag); ?>" <?= $this->input->get('search') == $tag ? 'selected' : '' ?>>
                                <?= htmlspecialchars($tag); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
        </div>

        <!-- Grid PDF -->
        <div class="row g-3 pdf-grid-row">
            <?php if (!empty($pdf_files)): ?>
                <?php foreach ($pdf_files as $pdf): ?>
                    <?php if (!is_object($pdf) || !isset($pdf->id)) continue; ?>
                    <div class="col-md-4 col-lg-3">
                        <div class="card shadow-sm h-100 border-0">
                            <div class="child-class"
                                style="background-image: url('<?= !empty($pdf->cover) ? base_url($pdf->cover) : base_url('assets/img/default-cover.png') ?>');">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="fw-bold mb-2"><?= htmlspecialchars($pdf->judul) ?></h5>

                                <?php if (!empty($pdf->tags)): ?>
                                    <div class="mb-2">
                                        <?php foreach (explode(',', $pdf->tags) as $tag): ?>
                                            <a href="<?= base_url('app/pdf_new?search=' . urlencode(trim($tag))) ?>" class="tag-badge"><?= htmlspecialchars(trim($tag)) ?></a>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <p class="text-muted small mb-2" style="max-height: 50px; overflow-y: auto;">
                                    <?= nl2br(htmlspecialchars($pdf->deskripsi)) ?>
                                </p>

                                <div class="mt-auto d-flex justify-content-between align-items-center">
                                    <button class="btn btn-sm btn-primary" data-toggle="modal"
                                        data-target="#pdfModal<?= $pdf->id ?>">
                                        <i class="fa fa-eye"></i> Lihat PDF
                                    </button>
                                    <span class="badge badge-secondary">
                                        <i class="fa fa-chart-line"></i> <?= $pdf->views_count ?? 0 ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal PDF -->
                    <div class="modal fade modal-pdf" id="pdfModal<?= $pdf->id ?>" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header bg-primary text-white">
                                    <?php $status_color = ($pdf->status ?? '') == 'active' ? 'green' : 'red'; ?>
                                    <span style="width:12px; height:12px; background-color:<?= $status_color ?>; border-radius:50%; display:inline-block; margin-right:10px;"></span>
                                    <h5 class="modal-title d-inline"><?= htmlspecialchars($pdf->judul) ?></h5>
                                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                                </div>

                                <div class="modal-body d-flex" style="gap:20px;">
                                    <!-- Left -->
                                    <div class="left-side" style="flex:1; max-height:580px; display:flex; flex-direction:column; position:relative;">
                                        <div style="overflow-y:auto; flex:1; padding-bottom:60px;">
                                            <p><strong></strong> <?= htmlspecialchars($pdf->appload_by ?? '-') ?></p>
                                            <img src="<?= !empty($pdf->cover) ? base_url($pdf->cover) : base_url('assets/img/default-cover.png') ?>" style="width:100%; max-height:180px; object-fit:cover;" class="mb-2">
                                            <p><?= nl2br(htmlspecialchars($pdf->deskripsi ?? '')) ?></p>
                                            <small class="text-muted"><i class="fa fa-calendar"></i> <?= !empty($pdf->created_at) ? date('d M Y', strtotime($pdf->created_at)) : '-' ?></small>
                                        </div>
                                        <div style="flex-shrink:0; padding:5px;">
                                            <a href="<?= base_url($pdf->file_path ?? '#') ?>" target="_blank" class="btn btn-primary btn-block pdf-footer-btn" data-pdf-id="<?= $pdf->id ?>">
                                                <i class="fa fa-file-pdf"></i> Buka PDF
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Right (Komentar) -->
                                    <div class="right-side" style="flex:1; max-height:580px; overflow-y:auto; border-left:1px solid #ddd; padding-left:15px; display:flex; flex-direction:column;">
                                        <?php $sess = $this->session->userdata('sess_userdata_pakopintar') ?? []; ?>

                                        <!-- Input komentar -->
                                        <div class="mb-3 d-flex align-items-center">
                                            <div style="width:30px; height:30px; border-radius:50%; margin-right:10px; overflow:hidden;">
                                                <?php if (!empty($sess['foto'])): ?>
                                                    <img src="<?= base_url($sess['foto']) ?>" style="width:100%; height:100%; object-fit:cover;">
                                                <?php else: ?>
                                                    <div style="width:100%; height:100%; background-color:#ccc;"></div>
                                                <?php endif; ?>
                                            </div>
                                            <strong><?= htmlspecialchars($sess['display_name'] ?? $sess['username'] ?? '-') ?></strong>
                                        </div>
                                        <div class="mb-3">
                                            <textarea id="new-comment-<?= $pdf->id ?>" class="form-control mb-1" placeholder="Tulis komentar..." rows="2"></textarea>
                                            <button class="btn btn-sm btn-primary" onclick="postComment(<?= $pdf->id ?>)">Post</button>
                                        </div>

                                        <!-- Daftar komentar -->
                                        <div id="comments-list-<?= $pdf->id ?>" style="overflow-y:auto; flex:1;">
                                            <?php $pdf_comments = $comments[$pdf->id] ?? []; ?>
                                            <?php if (!empty($pdf_comments)): ?>
                                                <?php foreach ($pdf_comments as $comment): ?>
                                                    <div class="comment-box" id="comment-<?= $comment->id ?>">
                                                        <div class="comment-header">
                                                            <div class="comment-info">
                                                                <strong class="comment-user"><?= htmlspecialchars($comment->display_name ?? $comment->username ?? '-') ?></strong><br>
                                                                <span class="comment-date"><i class="fa fa-clock-o"></i> <?= date('d M Y H:i', strtotime($comment->tanggal_komentar)) ?></span>
                                                            </div>
                                                            <div class="comment-actions">
                                                                <i class="fa fa-thumbs-up like-btn <?= ($comment->liked ?? false) ? 'liked' : '' ?>" data-id="<?= $comment->id ?>"></i>
                                                                <span id="like-count-<?= $comment->id ?>"><?= $comment->likes ?? 0 ?></span>
                                                            </div>
                                                        </div>
                                                        <div class="comment-body mt-1">
                                                            <?= nl2br(htmlspecialchars($comment->isi_komentar)) ?>
                                                        </div>

                                                        <div class="comment-footer">
                                                            <button type="button" onclick="toggleReplyForm(<?= $comment->id ?>)">Reply</button>
                                                        </div>

                                                        <!-- Form Reply -->
                                                        <div id="reply-form-<?= $comment->id ?>" class="reply-form">
                                                            <textarea id="reply-<?= $comment->id ?>" class="form-control mb-1" placeholder="Tulis balasan..." rows="1"></textarea>
                                                            <button class="btn btn-sm btn-secondary" onclick="postReply(<?= $pdf->id ?>, <?= $comment->id ?>)">Kirim</button>
                                                        </div>

                                                        <!-- Replies -->
                                                        <div id="replies-list-<?= $comment->id ?>" class="mt-2 ml-3">
                                                            <?php foreach ($comment->replies ?? [] as $reply): ?>
                                                                <div class="reply-box">
                                                                    <div class="comment-header">
                                                                        <div class="comment-info">
                                                                            <strong class="comment-user"><?= htmlspecialchars($reply->display_name ?? $reply->username ?? '-') ?></strong><br>
                                                                            <span class="comment-date"><i class="fa fa-clock-o"></i> <?= date('d M Y H:i', strtotime($reply->tanggal_komentar)) ?></span>
                                                                        </div>
                                                                        <div class="comment-actions">
                                                                            <i class="fa fa-thumbs-up like-btn" data-id="<?= $reply->id ?>"></i>
                                                                            <span id="like-count-<?= $reply->id ?>"><?= $reply->likes ?? 0 ?></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="comment-body mt-1">
                                                                        <?= nl2br(htmlspecialchars($reply->isi_komentar)) ?>
                                                                    </div>
                                                                </div>
                                                            <?php endforeach; ?>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <p class="text-muted">Belum ada komentar.</p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center mt-5">
                    <h5 class="text-muted">Belum ada file PDF yang diunggah.</h5>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $this->load->view('app/base/base_js'); ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function toggleReplyForm(commentId) {
        const form = document.getElementById('reply-form-' + commentId);
        if (form) {
            form.style.display = form.style.display === 'none' || form.style.display === '' ? 'block' : 'none';
        }
    }

    function postComment(pdf_id) {
        var content = document.getElementById('new-comment-' + pdf_id).value;
        if (!content) return;
        fetch('<?= base_url("app/post_comment") ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'pdf_id=' + pdf_id + '&content=' + encodeURIComponent(content)
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    location.reload(); // agar tetap sinkron dan semua komentar muncul
                }
            });
    }

    function postReply(pdf_id, parent_id) {
        var content = document.getElementById('reply-' + parent_id).value;
        if (!content) return;
        fetch('<?= base_url("app/post_reply") ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'pdf_id=' + pdf_id + '&parent_id=' + parent_id + '&content=' + encodeURIComponent(content)
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    location.reload(); // reload agar reply tetap tampil saat refresh
                }
            });
    }

    $(document).ready(function() {
        $('.pdf-footer-btn').on('click', function(e) {
            e.preventDefault();
            let pdfUrl = $(this).attr('href');
            let pdfId = $(this).data('pdf-id');
            $.post("<?= base_url('app/increment_view'); ?>", {
                id: pdfId
            }, function() {
                window.open(pdfUrl, '_blank');
            });
        });
    });
</script>
