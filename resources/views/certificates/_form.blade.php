@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <div class="fw-bold mb-1">Quyidagi xatolarni tuzating:</div>
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row">
    <div class="col-12 mb-3">
        <label class="form-label" for="full_name">F.I.O <span class="text-danger">*</span></label>
        <input type="text" id="full_name" name="full_name" class="form-control @error('full_name') is-invalid @enderror"
               value="{{ old('full_name', $certificate->full_name ?? '') }}"
               placeholder="Familiyasi, ismi, sharifi" required>
        @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label" for="training_hours">Necha soat o'qigani <span class="text-danger">*</span></label>
        <input type="number" id="training_hours" name="training_hours" min="1"
               class="form-control @error('training_hours') is-invalid @enderror"
               value="{{ old('training_hours', $certificate->training_hours ?? '') }}" placeholder="Soat" required>
        @error('training_hours') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-8 mb-3">
        <label class="form-label" for="categories">Qaysi toifa <span class="text-danger">*</span></label>
        <input type="text" id="categories" name="categories" class="form-control @error('categories') is-invalid @enderror"
               value="{{ old('categories', $certificate->categories ?? '') }}" placeholder="Masalan: B, C" required>
        @error('categories') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label" for="start_date">O'quv boshlang'ich sanasi <span class="text-danger">*</span></label>
        <input type="date" id="start_date" name="start_date" class="form-control @error('start_date') is-invalid @enderror"
               value="{{ old('start_date', isset($certificate) ? $certificate->start_date->format('Y-m-d') : '') }}" required>
        @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label" for="end_date">O'quv tugatish sanasi <span class="text-danger">*</span></label>
        <input type="date" id="end_date" name="end_date" class="form-control @error('end_date') is-invalid @enderror"
               value="{{ old('end_date', isset($certificate) ? $certificate->end_date->format('Y-m-d') : '') }}" required>
        @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label" for="exam_date">Imtihon sanasi <span class="text-danger">*</span></label>
        <input type="date" id="exam_date" name="exam_date" class="form-control @error('exam_date') is-invalid @enderror"
               value="{{ old('exam_date', isset($certificate) ? $certificate->exam_date->format('Y-m-d') : '') }}" required>
        @error('exam_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label" for="meeting_number">Majlis qarori raqami <span class="text-danger">*</span></label>
        <input type="text" id="meeting_number" name="meeting_number" class="form-control @error('meeting_number') is-invalid @enderror"
               value="{{ old('meeting_number', $certificate->meeting_number ?? '') }}" placeholder="Masalan: 00" required>
        @error('meeting_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label" for="issue_date">Hujjat berilgan sanasi <span class="text-danger">*</span></label>
        <input type="date" id="issue_date" name="issue_date" class="form-control @error('issue_date') is-invalid @enderror"
               value="{{ old('issue_date', isset($certificate) ? $certificate->issue_date->format('Y-m-d') : '') }}" required>
        @error('issue_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label" for="grade_yhhq">YHHQ bo'yicha baho <span class="text-danger">*</span></label>
        <select id="grade_yhhq" name="grade_yhhq" class="form-select @error('grade_yhhq') is-invalid @enderror" required>
            <option value="">Tanlang</option>
            @foreach ([3 => "3 — Qoniqarli", 4 => "4 — Yaxshi", 5 => "5 — A'lo"] as $value => $label)
                <option value="{{ $value }}" {{ (int) old('grade_yhhq', $certificate->grade_yhhq ?? 0) === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('grade_yhhq') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label" for="grade_theory_practice">Nazariy amaliyot bahosi <span class="text-danger">*</span></label>
        <select id="grade_theory_practice" name="grade_theory_practice" class="form-select @error('grade_theory_practice') is-invalid @enderror" required>
            <option value="">Tanlang</option>
            @foreach ([3 => "3 — Qoniqarli", 4 => "4 — Yaxshi", 5 => "5 — A'lo"] as $value => $label)
                <option value="{{ $value }}" {{ (int) old('grade_theory_practice', $certificate->grade_theory_practice ?? 0) === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('grade_theory_practice') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label" for="grade_machine_control">Texnikani boshqarish bahosi <span class="text-danger">*</span></label>
        <select id="grade_machine_control" name="grade_machine_control" class="form-select @error('grade_machine_control') is-invalid @enderror" required>
            <option value="">Tanlang</option>
            @foreach ([3 => "3 — Qoniqarli", 4 => "4 — Yaxshi", 5 => "5 — A'lo"] as $value => $label)
                <option value="{{ $value }}" {{ (int) old('grade_machine_control', $certificate->grade_machine_control ?? 0) === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('grade_machine_control') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 mb-3">
        <label class="form-label" for="commission_head_name">Komissiya rahbari F.I.O <span class="text-danger">*</span></label>
        <input type="text" id="commission_head_name" name="commission_head_name"
               class="form-control @error('commission_head_name') is-invalid @enderror"
               value="{{ old('commission_head_name', $certificate->commission_head_name ?? '') }}"
               placeholder="Familiyasi, ismi, sharifi" required>
        @error('commission_head_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
