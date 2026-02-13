<?php

namespace App\Http\Controllers;

use App\Services\ContactService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;

class ContactController extends Controller
{
    public function __construct(
        private ContactService $contactService
    ) {}


    public function index(): JsonResponse
    {
        try {
            $contacts = $this->contactService->getAllContacts();

            return response()->json([
                'success' => true,
                'data' => $contacts
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao buscar contatos',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'nullable|string|max:20',
                'addresses' => 'nullable|array',
                'addresses.*.zip_code' => 'required|string|max:10',
                'addresses.*.city' => 'required|string|max:255',
                'addresses.*.state' => 'required|string|max:2',
                'addresses.*.address' => 'required|string|max:255',
                'addresses.*.address_number' => 'required|string|max:20',
            ]);

            $contact = $this->contactService->createContact($validated);

            return response()->json([
                'success' => true,
                'message' => 'Contato criado com sucesso',
                'data' => $contact
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar contato',
                'error' => $e->getMessage()
            ], 400);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $contact = $this->contactService->getContactById($id);

            if (!$contact) {
                return response()->json([
                    'success' => false,
                    'message' => 'Contato não encontrado'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $contact
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao buscar contato',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'email' => 'sometimes|required|email|max:255',
                'phone' => 'nullable|string|max:20',
                'addresses' => 'nullable|array',
                'addresses.*.zip_code' => 'required|string|max:10',
                'addresses.*.city' => 'required|string|max:255',
                'addresses.*.state' => 'required|string|max:2',
                'addresses.*.address' => 'required|string|max:255',
                'addresses.*.address_number' => 'required|string|max:20',
            ]);

            $contact = $this->contactService->updateContact($id, $validated);

            if (!$contact) {
                return response()->json([
                    'success' => false,
                    'message' => 'Contato não encontrado'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Contato atualizado com sucesso',
                'data' => $contact
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar contato',
                'error' => $e->getMessage()
            ], 400);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $deleted = $this->contactService->deleteContact($id);

            if (!$deleted) {
                return response()->json([
                    'success' => false,
                    'message' => 'Contato não encontrado'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Contato excluído com sucesso'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao excluir contato',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
