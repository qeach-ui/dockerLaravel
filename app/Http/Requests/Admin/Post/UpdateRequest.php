<?php

namespace App\Http\Requests\Admin\Post;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string',
            'content' => 'required|string',
            'preview_image' => 'nullable|image',
            'category_id' => 'required|integer|exists:categories,id',
            'tag_ids' => 'required|array',
            'tag_ids.*' => 'integer|exists:tags,id',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Поле "Название" обязательно для заполнения.',
            'title.string' => 'Поле "Название" должно быть строкой.',
            'content.required' => 'Поле "Контент" обязательно для заполнения.',
            'content.string' => 'Поле "Контент" должно быть строкой.',
            'preview_image.image' => 'Файл превью должен быть изображением.',
            'category_id.required' => 'Выберите категорию.',
            'category_id.integer' => 'Категория должна быть целым числом.',
            'category_id.exists' => 'Выбранная категория не существует.',
            'tag_ids.required' => 'Выберите хотя бы один тег.',
            'tag_ids.array' => 'Теги должны быть массивом.',
            'tag_ids.*.integer' => 'Идентификатор тега должен быть целым числом.',
            'tag_ids.*.exists' => 'Выбранный тег не существует.',
        ];
    }
}
