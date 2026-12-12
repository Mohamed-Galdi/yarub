<div class="video-field video-file-field">
    <label id="video-file-label" for="video-file">ملف الفيديو <span>{{ $initial || !$video->video_path ? 'مطلوب' : 'اختياري للاستبدال' }}</span></label>
    <div class="video-upload" data-file-picker>
        <input id="video-file" type="file" name="video" accept="video/mp4,video/quicktime,.mp4,.mov" @required($initial || !$video->video_path) aria-labelledby="video-file-label" aria-describedby="error-video" data-required-message="اختر ملف الفيديو للمتابعة.">
        <svg class="video-upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16V4m-4 4 4-4 4 4M4 15v4a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-4"/></svg>
        <div class="video-upload-copy">
            <span class="video-upload-name" data-file-name data-empty="لم يتم اختيار فيديو" dir="auto" aria-live="polite">لم يتم اختيار فيديو</span>
        </div>
        <span class="video-upload-action" data-file-action data-choose="اختيار فيديو" data-change="تغيير الفيديو" aria-hidden="true">اختيار فيديو</span>
    </div>
    <p id="error-video" data-error="video" class="video-error-text" hidden></p>
</div>
<div class="video-field">
    <label id="cover-file-label" for="cover-file">صورة الغلاف <span>اختياري</span></label>
    <div class="video-upload" data-file-picker>
        <input id="cover-file" type="file" name="cover" accept="image/jpeg,image/png,image/webp" aria-labelledby="cover-file-label" aria-describedby="cover-file-note error-cover">
        <svg class="video-upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8" cy="8" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
        <div class="video-upload-copy">
            <span class="video-upload-name" data-file-name data-empty="لم يتم اختيار صورة" dir="auto" aria-live="polite">لم يتم اختيار صورة</span>
        </div>
        <span class="video-upload-action" data-file-action data-choose="اختيار صورة" data-change="تغيير الصورة" aria-hidden="true">اختيار صورة</span>
    </div>
    <p id="cover-file-note" class="video-upload-note">{{ !$initial && $video->cover_origin === 'custom' ? 'نحتفظ بالغلاف الحالي ما لم تختر صورة أخرى.' : 'نختار غلافًا من الفيديو تلقائيًا.' }}</p>
    <p id="error-cover" data-error="cover" class="video-error-text" hidden></p>
</div>
<input type="hidden" name="request_key" value="{{ $requestKey }}">
