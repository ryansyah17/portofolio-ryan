@extends('layouts.admin')

@section('title', 'Edit CV')

@section('content')
<div class="form-container">
    <form action="{{ route('admin.cv.update') }}" method="POST" enctype="multipart/form-data" id="cvForm">
        @csrf
        @method('PUT')

        <!-- Personal Information Section -->
        <div class="section">
            <h3 class="section-title">Informasi Pribadi</h3>
            
            <div class="form-group">
                <label for="name">Nama Lengkap *</label>
                <input type="text" name="personal_info[name]" id="name" 
                       value="{{ old('personal_info.name', $cv->personal_info['name'] ?? '') }}" required>
            </div>

            <div class="form-group">
                <label for="title">Judul Profesional (e.g., Full Stack Developer)</label>
                <input type="text" name="personal_info[title]" id="title" 
                       value="{{ old('personal_info.title', $cv->personal_info['title'] ?? '') }}">
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" name="personal_info[email]" id="email" 
                       value="{{ old('personal_info.email', $cv->personal_info['email'] ?? '') }}" required>
            </div>

            <div class="form-group">
                <label for="phone">No. HP</label>
                <input type="text" name="personal_info[phone]" id="phone" 
                       value="{{ old('personal_info.phone', $cv->personal_info['phone'] ?? '') }}">
            </div>

            <div class="form-group">
                <label for="address">Alamat</label>
                <textarea name="personal_info[address]" id="address" rows="3">{{ old('personal_info.address', $cv->personal_info['address'] ?? '') }}</textarea>
            </div>

            <div class="form-group">
                <label for="linkedin">LinkedIn URL</label>
                <input type="url" name="personal_info[linkedin]" id="linkedin" 
                       value="{{ old('personal_info.linkedin', $cv->personal_info['linkedin'] ?? '') }}">
            </div>

            <div class="form-group">
                <label for="github">GitHub URL</label>
                <input type="url" name="personal_info[github]" id="github" 
                       value="{{ old('personal_info.github', $cv->personal_info['github'] ?? '') }}">
            </div>

            <div class="form-group">
                <label for="website">Website Pribadi</label>
                <input type="url" name="personal_info[website]" id="website" 
                       value="{{ old('personal_info.website', $cv->personal_info['website'] ?? '') }}">
            </div>
        </div>

        <!-- About Me Section -->
        <div class="section">
            <h3 class="section-title">Tentang Saya</h3>
            <div class="form-group">
                <label for="about_me">Deskripsi Singkat *</label>
                <textarea name="about_me" id="about_me" rows="5" required>{{ old('about_me', $cv->about_me ?? '') }}</textarea>
            </div>
        </div>

        <!-- Work Experiences Section -->
        <div class="section">
            <h3 class="section-title">Pengalaman Kerja</h3>
            <div id="workExperiences">
                @php
                    $workExperiences = old('work_experiences', $cv->work_experiences ?? []);
                    if (empty($workExperiences)) {
                        $workExperiences = [['position' => '', 'company' => '', 'start_date' => '', 'end_date' => '', 'current' => false, 'description' => '']];
                    }
                @endphp
                
                @foreach($workExperiences as $index => $experience)
                <div class="experience-item item-group">
                    <div class="form-group">
                        <label>Posisi *</label>
                        <input type="text" name="work_experiences[{{ $index }}][position]" 
                               value="{{ $experience['position'] ?? '' }}" required>
                    </div>

                    <div class="form-group">
                        <label>Nama Perusahaan *</label>
                        <input type="text" name="work_experiences[{{ $index }}][company]" 
                               value="{{ $experience['company'] ?? '' }}" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Tanggal Mulai *</label>
                            <input type="month" name="work_experiences[{{ $index }}][start_date]" 
                                   value="{{ $experience['start_date'] ?? '' }}" required>
                        </div>

                        <div class="form-group">
                            <label>Tanggal Selesai</label>
                            <input type="month" name="work_experiences[{{ $index }}][end_date]" 
                                   value="{{ $experience['end_date'] ?? '' }}">
                        </div>

                        <div class="form-group checkbox-group">
                            <label>
                                <input type="checkbox" name="work_experiences[{{ $index }}][current]" value="1" 
                                       {{ isset($experience['current']) && $experience['current'] ? 'checked' : '' }}>
                                Masih Bekerja
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi Pekerjaan</label>
                        <textarea name="work_experiences[{{ $index }}][description]" rows="3">{{ $experience['description'] ?? '' }}</textarea>
                    </div>

                    @if($index > 0)
                    <button type="button" class="btn btn-danger remove-item" data-type="experience">Hapus</button>
                    @endif
                </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-secondary" id="addExperience">+ Tambah Pengalaman Kerja</button>
        </div>

        <!-- Education Section -->
        <div class="section">
            <h3 class="section-title">Pendidikan</h3>
            <div id="educations">
                @php
                    $educations = old('educations', $cv->educations ?? []);
                    if (empty($educations)) {
                        $educations = [['institution' => '', 'location' => '', 'degree' => '', 'major' => '', 'gpa' => '', 'start_date' => '', 'end_date' => '']];
                    }
                @endphp
                
                @foreach($educations as $index => $education)
                <div class="education-item item-group">
                    <div class="form-group">
                        <label>Nama Institusi *</label>
                        <input type="text" name="educations[{{ $index }}][institution]" 
                               value="{{ $education['institution'] ?? '' }}" required>
                    </div>

                    <div class="form-group">
                        <label>Lokasi</label>
                        <input type="text" name="educations[{{ $index }}][location]" 
                               value="{{ $education['location'] ?? '' }}">
                    </div>

                    <div class="form-group">
                        <label>Gelar (e.g., S1, S2) *</label>
                        <input type="text" name="educations[{{ $index }}][degree]" 
                               value="{{ $education['degree'] ?? '' }}" required>
                    </div>

                    <div class="form-group">
                        <label>Jurusan *</label>
                        <input type="text" name="educations[{{ $index }}][major]" 
                               value="{{ $education['major'] ?? '' }}" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Nilai/IPK</label>
                            <input type="text" name="educations[{{ $index }}][gpa]" 
                                   value="{{ $education['gpa'] ?? '' }}" placeholder="e.g., 3.75">
                        </div>

                        <div class="form-group">
                            <label>Tahun Mulai *</label>
                            <input type="number" name="educations[{{ $index }}][start_date]" 
                                   value="{{ $education['start_date'] ?? '' }}" min="1900" max="2030" required>
                        </div>

                        <div class="form-group">
                            <label>Tahun Selesai *</label>
                            <input type="number" name="educations[{{ $index }}][end_date]" 
                                   value="{{ $education['end_date'] ?? '' }}" min="1900" max="2030" required>
                        </div>
                    </div>

                    @if($index > 0)
                    <button type="button" class="btn btn-danger remove-item" data-type="education">Hapus</button>
                    @endif
                </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-secondary" id="addEducation">+ Tambah Pendidikan</button>
        </div>

        <!-- Organizations Section -->
        <div class="section">
            <h3 class="section-title">Pengalaman Organisasi</h3>
            <div id="organizations">
                @php
                    $organizations = old('organizations', $cv->organizations ?? []);
                    if (empty($organizations)) {
                        $organizations = [['name' => '', 'position' => '', 'start_date' => '', 'end_date' => '', 'description' => '']];
                    }
                @endphp
                
                @foreach($organizations as $index => $organization)
                <div class="organization-item item-group">
                    <div class="form-group">
                        <label>Nama Organisasi *</label>
                        <input type="text" name="organizations[{{ $index }}][name]" 
                               value="{{ $organization['name'] ?? '' }}" required>
                    </div>

                    <div class="form-group">
                        <label>Jabatan *</label>
                        <input type="text" name="organizations[{{ $index }}][position]" 
                               value="{{ $organization['position'] ?? '' }}" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Tahun Mulai *</label>
                            <input type="number" name="organizations[{{ $index }}][start_date]" 
                                   value="{{ $organization['start_date'] ?? '' }}" min="1900" max="2030" required>
                        </div>

                        <div class="form-group">
                            <label>Tahun Selesai</label>
                            <input type="number" name="organizations[{{ $index }}][end_date]" 
                                   value="{{ $organization['end_date'] ?? '' }}" min="1900" max="2030">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi Aktivitas</label>
                        <textarea name="organizations[{{ $index }}][description]" rows="2">{{ $organization['description'] ?? '' }}</textarea>
                    </div>

                    @if($index > 0)
                    <button type="button" class="btn btn-danger remove-item" data-type="organization">Hapus</button>
                    @endif
                </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-secondary" id="addOrganization">+ Tambah Organisasi</button>
        </div>

        <!-- Skills Section -->
        <div class="section">
            <h3 class="section-title">Skills & Kemampuan</h3>
            <div class="form-group">
                <label>Daftar Skills (pisahkan dengan koma) *</label>
                <textarea name="skills" rows="3" placeholder="e.g., PHP, Laravel, JavaScript, Vue.js, MySQL, Git">{{ old('skills', isset($cv->skills) ? implode(', ', $cv->skills) : '') }}</textarea>
                <small>Pisahkan setiap skill dengan koma</small>
            </div>
        </div>

        <!-- Achievements Section -->
        <div class="section">
            <h3 class="section-title">Pencapaian & Sertifikasi</h3>
            <div id="achievements">
                @php
                    $achievements = old('achievements', $cv->achievements ?? []);
                    if (empty($achievements)) {
                        $achievements = [['title' => '', 'year' => '', 'description' => '']];
                    }
                @endphp
                
                @foreach($achievements as $index => $achievement)
                <div class="achievement-item item-group">
                    <div class="form-group">
                        <label>Judul Pencapaian *</label>
                        <input type="text" name="achievements[{{ $index }}][title]" 
                               value="{{ $achievement['title'] ?? '' }}" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Tahun</label>
                            <input type="number" name="achievements[{{ $index }}][year]" 
                                   value="{{ $achievement['year'] ?? '' }}" min="1900" max="2030">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="achievements[{{ $index }}][description]" rows="2">{{ $achievement['description'] ?? '' }}</textarea>
                    </div>

                    @if($index > 0)
                    <button type="button" class="btn btn-danger remove-item" data-type="achievement">Hapus</button>
                    @endif
                </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-secondary" id="addAchievement">+ Tambah Pencapaian</button>
        </div>

        <!-- PDF File Upload -->
        <div class="section">
            <h3 class="section-title">File CV (PDF)</h3>
            <div class="form-group">
                <label for="file">Upload File PDF</label>
                @if(isset($cv) && $cv->file_path)
                <div style="margin-bottom: 10px;">
                    <i class="fas fa-file-pdf" style="color: #ef4444; font-size: 1.5rem;"></i>
                    <span>File saat ini: {{ basename($cv->file_path) }}</span>
                </div>
                @endif
                <input type="file" name="file" id="file" accept=".pdf">
                <small>Upload versi PDF CV Anda (maks: 5MB)</small>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan CV</button>
            <a href="{{ route('admin.cv.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>

<style>
.section {
    background: var(--dark-light);
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 25px;
}

.section-title {
    color: var(--primary);
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid var(--primary);
}

.form-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}

.item-group {
    background: var(--dark);
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 15px;
    border-left: 4px solid var(--primary);
}

.checkbox-group {
    display: flex;
    align-items: center;
    margin-top: 25px;
}

.checkbox-group input[type="checkbox"] {
    width: auto;
    margin-right: 10px;
}

.btn-secondary {
    background: #6b7280;
    color: white;
}

.btn-secondary:hover {
    background: #4b5563;
}

.btn-danger {
    background: var(--danger);
    color: white;
    padding: 8px 15px;
    font-size: 0.9rem;
}

.form-actions {
    display: flex;
    gap: 15px;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #334155;
}

.btn-primary {
    background: var(--primary);
    color: white;
}

small {
    color: var(--text-secondary);
    font-size: 0.8rem;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add Work Experience
    document.getElementById('addExperience').addEventListener('click', function() {
        addItem('workExperiences', 'experience');
    });

    // Add Education
    document.getElementById('addEducation').addEventListener('click', function() {
        addItem('educations', 'education');
    });

    // Add Organization
    document.getElementById('addOrganization').addEventListener('click', function() {
        addItem('organizations', 'organization');
    });

    // Add Achievement
    document.getElementById('addAchievement').addEventListener('click', function() {
        addItem('achievements', 'achievement');
    });

    // Remove item
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-item')) {
            e.target.closest('.item-group').remove();
        }
    });

    function addItem(containerId, type) {
        const container = document.getElementById(containerId);
        const index = container.children.length;
        
        let html = '';
        
        switch(type) {
            case 'experience':
                html = `
                <div class="experience-item item-group">
                    <div class="form-group">
                        <label>Posisi *</label>
                        <input type="text" name="work_experiences[${index}][position]" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Perusahaan *</label>
                        <input type="text" name="work_experiences[${index}][company]" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tanggal Mulai *</label>
                            <input type="month" name="work_experiences[${index}][start_date]" required>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Selesai</label>
                            <input type="month" name="work_experiences[${index}][end_date]">
                        </div>
                        <div class="form-group checkbox-group">
                            <label>
                                <input type="checkbox" name="work_experiences[${index}][current]" value="1">
                                Masih Bekerja
                            </label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi Pekerjaan</label>
                        <textarea name="work_experiences[${index}][description]" rows="3"></textarea>
                    </div>
                    <button type="button" class="btn btn-danger remove-item" data-type="experience">Hapus</button>
                </div>`;
                break;
                
            case 'education':
                html = `
                <div class="education-item item-group">
                    <div class="form-group">
                        <label>Nama Institusi *</label>
                        <input type="text" name="educations[${index}][institution]" required>
                    </div>
                    <div class="form-group">
                        <label>Lokasi</label>
                        <input type="text" name="educations[${index}][location]">
                    </div>
                    <div class="form-group">
                        <label>Gelar *</label>
                        <input type="text" name="educations[${index}][degree]" required>
                    </div>
                    <div class="form-group">
                        <label>Jurusan *</label>
                        <input type="text" name="educations[${index}][major]" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nilai/IPK</label>
                            <input type="text" name="educations[${index}][gpa]" placeholder="e.g., 3.75">
                        </div>
                        <div class="form-group">
                            <label>Tahun Mulai *</label>
                            <input type="number" name="educations[${index}][start_date]" min="1900" max="2030" required>
                        </div>
                        <div class="form-group">
                            <label>Tahun Selesai *</label>
                            <input type="number" name="educations[${index}][end_date]" min="1900" max="2030" required>
                        </div>
                    </div>
                    <button type="button" class="btn btn-danger remove-item" data-type="education">Hapus</button>
                </div>`;
                break;
                
            case 'organization':
                html = `
                <div class="organization-item item-group">
                    <div class="form-group">
                        <label>Nama Organisasi *</label>
                        <input type="text" name="organizations[${index}][name]" required>
                    </div>
                    <div class="form-group">
                        <label>Jabatan *</label>
                        <input type="text" name="organizations[${index}][position]" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tahun Mulai *</label>
                            <input type="number" name="organizations[${index}][start_date]" min="1900" max="2030" required>
                        </div>
                        <div class="form-group">
                            <label>Tahun Selesai</label>
                            <input type="number" name="organizations[${index}][end_date]" min="1900" max="2030">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi Aktivitas</label>
                        <textarea name="organizations[${index}][description]" rows="2"></textarea>
                    </div>
                    <button type="button" class="btn btn-danger remove-item" data-type="organization">Hapus</button>
                </div>`;
                break;
                
            case 'achievement':
                html = `
                <div class="achievement-item item-group">
                    <div class="form-group">
                        <label>Judul Pencapaian *</label>
                        <input type="text" name="achievements[${index}][title]" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tahun</label>
                            <input type="number" name="achievements[${index}][year]" min="1900" max="2030">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="achievements[${index}][description]" rows="2"></textarea>
                    </div>
                    <button type="button" class="btn btn-danger remove-item" data-type="achievement">Hapus</button>
                </div>`;
                break;
        }
        
        container.insertAdjacentHTML('beforeend', html);
    }

    // Handle current job checkbox
    document.addEventListener('change', function(e) {
        if (e.target.name.includes('[current]')) {
            const endDateInput = e.target.closest('.form-row').querySelector('input[type="month"]');
            if (e.target.checked) {
                endDateInput.disabled = true;
                endDateInput.value = '';
            } else {
                endDateInput.disabled = false;
            }
        }
    });
});
</script>
@endsection