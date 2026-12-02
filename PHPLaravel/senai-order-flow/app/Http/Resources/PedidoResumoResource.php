<?php
declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class PedidoResumoResource extends JsonResource
{
    // Define quais dados do pedido serão enviados no JSON.
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'numero_pedido' => $this->numero_pedido,
            'status' => $this->status,
            'valor_total' => (float) $this->valor_total,

            // Inclui o cliente somente se o relacionamento estiver carregado.
            'cliente' => $this->whenLoaded('cliente', fn () => [
                'id' => $this->cliente->id,
                'razao_social' => $this->cliente->razao_social,
            ]),
        ];
    }
}
