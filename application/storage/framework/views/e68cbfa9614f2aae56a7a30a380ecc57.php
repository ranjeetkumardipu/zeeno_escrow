

<?php $__env->startSection('content'); ?>
<div class="dashboard-container-wrap">
    <div class="dashboard-body">
        <div class="container-fluid">

            <?php echo $__env->make($activeTemplate . 'partials.user.dashboard_header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="row justify-content-center mt-4">
                <div class="col-lg-12">

                    <div class="base--card radius--8 p-3 p-md-4">

                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
                            <h4 class="text--white mb-0"><?php echo app('translator')->get('Video Guide'); ?></h4>

                            <!-- 🌐 Language Switch -->
                            <div class="lang-switch">
                                <button class="lang-btn active" onclick="setLang('hi')">Hindi</button>
                                <button class="lang-btn" onclick="setLang('en')">English</button>
                            </div>
                        </div>

                        <p class="text--white mb-4 small">
                            <?php echo app('translator')->get('Watch step-by-step guides to use Zeeno Escrow.'); ?>
                        </p>

                        <?php
                        $videos = [
                            [
                                'hi' => 'i-DI5dskBWw',
                                'en' => 'i-DI5dskBWw',
                                'title' => 'What is Zeeno Escrow & How It Works'
                            ],
                            [
                                'hi' => 'xa9B1Feuw5U',
                                'en' => 'xa9B1Feuw5U',
                                'title' => 'How to Register on Zeeno Escrow'
                            ],
                            [
                                'hi' => 'VIDEO_ID_3',
                                'en' => 'VIDEO_ID_3',
                                'title' => 'Login & Dashboard Overview'
                            ],
                            [
                                'hi' => 'VIDEO_ID_4',
                                'en' => 'VIDEO_ID_4',
                                'title' => 'How to Create an Escrow'
                            ],
                            [
                                'hi' => 'VIDEO_ID_5',
                                'en' => 'VIDEO_ID_5',
                                'title' => 'How to Deposit Funds'
                            ],
                            [
                                'hi' => 'VIDEO_ID_6',
                                'en' => 'VIDEO_ID_6',
                                'title' => 'How to Withdraw Funds'
                            ],
                            [
                                'hi' => 'VIDEO_ID_7',
                                'en' => 'VIDEO_ID_7',
                                'title' => 'How to Raise a Dispute & Ticket'
                            ],
                        ];
                        ?>

                        <div class="row g-3 g-lg-4">

                            <!-- LEFT: Playlist -->
                            <div class="col-lg-7 order-2 order-lg-1">
                                <div class="video-list">

                                    <?php $__currentLoopData = $videos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $video): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="video-item"
                                         onclick="playHelpVideo(<?php echo e($index); ?>, this)">

                                        <div class="thumb">
                                            <img
                                                loading="lazy"
                                                src="https://img.youtube.com/vi/<?php echo e($video['hi']); ?>/mqdefault.jpg"
                                                alt="thumb">
                                            <span class="play-icon">▶</span>
                                        </div>

                                        <div class="video-meta">
                                            <div class="video-title"><?php echo e($video['title']); ?></div>
                                            <div class="video-sub">Zeeno Guide</div>
                                        </div>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                </div>
                            </div>

                            <!-- RIGHT: Player -->
                            <div class="col-lg-5 order-1 order-lg-2">
                                <div class="shorts-wrapper">
                                    <iframe id="helpVideoPlayer" allowfullscreen></iframe>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php $__env->startPush('style'); ?>
<style>
/* ===== Player ===== */
.shorts-wrapper{
    position:relative;
    width:100%;
    padding-top:177.77%;
    background:#000;
    border-radius:14px;
    overflow:hidden;
}
.shorts-wrapper iframe{
    position:absolute;
    inset:0;
    width:100%;
    height:100%;
    border:0;
}

/* ===== Language ===== */
.lang-switch{
    display:flex;
    gap:8px;
}
.lang-btn{
    padding:6px 14px;
    border-radius:8px;
    border:1px solid rgba(255,255,255,.25);
    background:transparent;
    color:#fff;
    cursor:pointer;
    font-size:13px;
}
.lang-btn.active{
    background:hsl(var(--base));
    border-color:hsl(var(--base));
}

/* ===== Playlist ===== */
.video-list{
    max-height:540px;
    overflow-y:auto;
    padding-right:4px;
}
.video-item{
    display:flex;
    gap:12px;
    padding:10px;
    border-radius:12px;
    cursor:pointer;
    margin-bottom:10px;
    background:rgba(255,255,255,.04);
    border:1px solid rgba(255,255,255,.08);
    transition:.25s;
}
.video-item:hover{
    background:rgba(0,255,150,.08);
    border-color:hsl(var(--base));
}
.video-item.active{
    background:hsl(var(--base)/.18);
    border-color:hsl(var(--base));
}

/* thumb */
.thumb{
    position:relative;
    width:90px;
    min-width:90px;
    height:160px;
    border-radius:10px;
    overflow:hidden;
    background:#000;
}
.thumb img{
    width:100%;
    height:100%;
    object-fit:cover;
}
.play-icon{
    position:absolute;
    inset:0;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:22px;
    background:rgba(0,0,0,.35);
}

/* meta */
.video-title{
    font-size:14px;
    color:#fff;
    line-height:1.35;
}
.video-sub{
    font-size:12px;
    opacity:.6;
}

@media(max-width:991px){
    .video-list{max-height:none;margin-top:18px;}
}
</style>
<?php $__env->stopPush(); ?>


<?php $__env->startPush('script'); ?>
<script>
const videos = <?php echo json_encode($videos, 15, 512) ?>;

let currentIndex = 0;
let currentLang = localStorage.getItem("zeeno_lang") || 'hi';

document.addEventListener("DOMContentLoaded", () => {
    const savedIndex = localStorage.getItem("zeeno_help_index");
    if(savedIndex !== null) currentIndex = parseInt(savedIndex);

    applyLangUI();
    loadVideo(currentIndex);
    highlightActive();
});

function setLang(lang){
    currentLang = lang;
    localStorage.setItem("zeeno_lang", lang);
    applyLangUI();
    loadVideo(currentIndex);
}

function applyLangUI(){
    document.querySelectorAll('.lang-btn').forEach(btn=>{
        btn.classList.remove('active');
    });
    document.querySelector(`.lang-btn[onclick="setLang('${currentLang}')"]`)
        ?.classList.add('active');
}

function playHelpVideo(index, el){
    currentIndex = index;
    loadVideo(currentIndex);
    highlightActive();
    localStorage.setItem("zeeno_help_index", currentIndex);

    if(window.innerWidth < 992){
        document.querySelector('.shorts-wrapper')
            .scrollIntoView({behavior:'smooth',block:'center'});
    }
}

function loadVideo(index){
    const player = document.getElementById('helpVideoPlayer');
    const videoId = videos[index][currentLang];
    player.src = "https://www.youtube.com/embed/" + videoId + "?rel=0";
}

function highlightActive(){
    document.querySelectorAll('.video-item').forEach((el,i)=>{
        el.classList.toggle('active', i === currentIndex);
    });
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make($activeTemplate . 'layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u656950068/domains/escrow.zeenotech.com/public_html/application/resources/views/presets/default/user/help_center.blade.php ENDPATH**/ ?>