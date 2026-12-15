
<dialog id="review-{{ $ticket->id }}" class="review-modal">

    <form method="POST"
          action="{{ route('pengguna.tickets.review.store', $ticket) }}">

        @csrf

        <div class="review-modal-header">
            <h2>Beri Ulasan</h2>

            <button type="button"
                    aria-label="Tutup"
                    onclick="this.closest('dialog').close()">
                &times;
            </button>
        </div>

        <p>Bagaimana pengalaman Anda dengan layanan MiruPaw?</p>

        <div class="review-service-info">
            <p>
                <strong>Layanan:</strong>
                {{ $ticket->service->name }}
            </p>

            <p>
                <strong>Kode tiket:</strong>
                {{ $ticket->code }}
            </p>

            <p>
                <strong>Pekerja:</strong>
                {{ $ticket->worker?->name ?? '-' }}
            </p>
        </div>

        <fieldset class="review-rating-group">

            <legend>Berikan rating</legend>

            <div class="star-rating">

                @for ($i = 5; $i >= 1; $i--)

                    <input type="radio"
                           name="rating"
                           id="star-{{ $ticket->id }}-{{ $i }}"
                           value="{{ $i }}"
                           required>

                    <label for="star-{{ $ticket->id }}-{{ $i }}"
                           title="{{ $i }} bintang"
                           aria-label="{{ $i }} bintang">
                        ★
                    </label>

                @endfor

            </div>

        </fieldset>

        <div class="review-comment">

            <label for="comment-{{ $ticket->id }}">
                Komentar (opsional)
            </label>

            <textarea
                id="comment-{{ $ticket->id }}"
                name="comment"
                rows="4"
                maxlength="1000"
                placeholder="Ceritakan pengalaman Anda..."
            ></textarea>

        </div>

        <div class="review-modal-footer">

            <button type="button"
                    class="groom-btn"
                    onclick="this.closest('dialog').close()">
                Batal
            </button>

            <button type="submit"
                    class="groom-btn groom-btn-primary">
                Kirim Ulasan
            </button>

        </div>

    </form>

</dialog>
