<?php

namespace App\Http\Requests;

use App\DTO\ProductSearchDTO;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use phpDocumentor\Reflection\Types\Nullable;

class ProductSearchRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Правила валидации
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'        => ['nullable', 'string', 'max:255'],
            'price_from'  => ['nullable', 'numeric', 'min:0'],
            'price_to'    => ['nullable', 'numeric', 'min:0', 'gte:price_from'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'in_stock'    => ['nullable', 'boolean'],
            'rating_from' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'page'        => ['nullable', 'integer', 'min:1'],
            'per_page'    => ['nullable', 'integer', 'min:1', 'max:100'],
            'sort_order'  => ['nullable', 'string', 'in:asc,desc', 'required_with:sort_by'],
        ];
    }

    /**
     * Сообщения ошибок валидации
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'price_to.gte'             => 'Цена "до" должна быть больше или равна цене "от"',
            'price_from.min'           => 'Цена не может быть отрицательной',
            'price_to.min'             => 'Цена не может быть отрицательной',
            'category_id.exists'       => 'Выбранная категория не существует',
            'rating_from.min'          => 'Рейтинг не может быть меньше 0',
            'rating_from.max'          => 'Рейтинг не может быть больше 5',
            'q.max'                    => 'Поисковый запрос не должен превышать 255 символов',
            'page.min'                 => 'Номер страницы должен быть больше 0',
            'per_page.min'             => 'Количество записей должно быть не менее 1',
            'per_page.max'             => 'Количество записей не может превышать 100',
            'sort_order.in'            => 'Направление сортировки должно быть по возрастанию или по убыванию',
            'sort_order.required_with' => 'Укажите направление сортировки (asc или desc)',
        ];
    }

    /**
     * Подготовка DTO
     *
     * @return ProductSearchDTO
     */
    public function getDto(): ProductSearchDTO
    {
        return new ProductSearchDTO(
            name: $this->input('name'),
            priceFrom: $this->input('price_from'),
            priceTo: $this->input('price_to'),
            categoryId: $this->input('category_id'),
            inStock: $this->input('in_stock'),
            rating: $this->input('rating_from'),
            page: (int) $this->input('page', 1),
            perPage: (int) $this->input('per_page', 15),
            sortOrder: $this->input('sort_order', 'asc'),
        );
    }
}
