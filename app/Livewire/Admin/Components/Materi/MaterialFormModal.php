<?php

namespace App\Livewire\Admin\Components\Materi;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\On;
use App\Models\Material;
use App\Models\LearningLayout;
use Illuminate\Support\Facades\Storage;

class MaterialFormModal extends Component
{
    use WithFileUploads;

    public bool $isOpen = false;
    public ?int $materialId = null;
    public string $title = '';
    public ?string $description = '';

    public string $media_type = 'pdf';
    public $mediaFile = null;
    public string $youtube_url = '';
    public ?string $content = '';

    public ?string $existingFilePath = null;

    #[On('open-material-modal')]
    public function openModal(?int $id = null): void
    {
        $this->resetValidation();
        $this->reset(['title', 'description', 'media_type', 'mediaFile', 'youtube_url', 'content', 'existingFilePath', 'materialId']);

        if ($id) {
            $material = Material::findOrFail($id);
            $this->materialId = $material->id;
            $this->title = $material->title;
            $this->description = $material->description;
            $this->media_type = $material->media_type ?? 'pdf';
            $this->content = $material->content ?? '';

            if ($this->media_type === 'youtube') {
                $this->youtube_url = $material->file_path ?? '';
            } else {
                $this->existingFilePath = $material->file_path;
            }
        }

        $this->isOpen = true;
    }

    public function updatedMediaType(): void
    {
        $this->reset(['mediaFile', 'youtube_url']);
    }

    public function getYoutubeEmbedUrlProperty(): ?string
    {
        if (empty($this->youtube_url)) {
            return null;
        }

        preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/_-]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $this->youtube_url, $match);

        return isset($match[1]) ? "https://www.youtube.com/embed/{$match[1]}" : null;
    }

    public function save(): void
    {
        $activeClassId = session('active_class_id');
        if (!$activeClassId) {
            $this->dispatch('toast-notification', ['type' => 'danger', 'message' => 'Pilih kelas aktif terlebih dahulu!']);
            return;
        }

        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'media_type' => 'required|in:pdf,image,youtube,none',
            'content' => 'nullable|string',
        ];

        if ($this->media_type === 'pdf') {
            $rules['mediaFile'] = $this->materialId ? 'nullable|mimes:pdf|max:20480' : 'required|mimes:pdf|max:20480';
        } elseif ($this->media_type === 'image') {
            $rules['mediaFile'] = $this->materialId ? 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120' : 'required|image|mimes:jpg,jpeg,png,webp|max:5120';
        } elseif ($this->media_type === 'youtube') {
            $rules['youtube_url'] = 'required|url';
        }

        $this->validate($rules, [
            'title.required' => 'Judul materi wajib diisi!',
            'mediaFile.required' => 'Berkas media wajib diunggah!',
            'mediaFile.mimes' => 'Format berkas tidak sesuai!',
            'youtube_url.required' => 'Link video YouTube wajib diisi!',
        ]);

        $filePath = $this->existingFilePath;

        // Simpan File PDF / Gambar ke Storage public
        if (in_array($this->media_type, ['pdf', 'image']) && $this->mediaFile) {
            if ($this->existingFilePath && Storage::disk('public')->exists($this->existingFilePath)) {
                Storage::disk('public')->delete($this->existingFilePath);
            }
            $folder = $this->media_type === 'pdf' ? 'materials/pdf' : 'materials/images';
            $filePath = $this->mediaFile->store($folder, 'public');
        } elseif ($this->media_type === 'youtube') {
            $filePath = $this->youtube_url;
        } elseif ($this->media_type === 'none') {
            $filePath = null;
        }

        // Simpan data ke tabel `materials`
        $material = Material::updateOrCreate(
            ['id' => $this->materialId],
            [
                'class_id' => $activeClassId,
                'title' => $this->title,
                'description' => $this->description,
                'media_type' => $this->media_type,
                'file_path' => $filePath,
                'content' => $this->content,
            ]
        );

        if (!$this->materialId) {
            $lastOrder = LearningLayout::where('class_id', $activeClassId)->max('order_position') ?? 0;
            LearningLayout::create([
                'class_id' => $activeClassId,
                'learnable_type' => Material::class,
                'learnable_id' => $material->id,
                'order_position' => $lastOrder + 1,
            ]);
        }

        $this->isOpen = false;
        $this->dispatch('toast-notification', ['type' => 'success', 'message' => 'Modul materi berhasil disimpan!']);
        $this->dispatch('refresh-materi-page');
    }
    public function closeModal()
    {
        $this->isOpen = false;
    }

    public function render()
    {
        return view('livewire.admin.components.materi.material-form-modal');
    }
}