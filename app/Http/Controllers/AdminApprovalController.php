<?php

namespace App\Http\Controllers;

use App\Models\ApprovalToken;
use App\Services\UserApprovalService;
use Illuminate\Http\Request;

class AdminApprovalController extends Controller
{
    protected UserApprovalService $approvalService;

    public function __construct(UserApprovalService $approvalService)
    {
        $this->approvalService = $approvalService;
    }

    public function showApprovalForm(string $token)
    {
        $approval = ApprovalToken::where('token', $token)->firstOrFail();
        $user = $approval->user;

        return view('approval.index', [
            'user' => $user,
            'token' => $token,
        ]);
    }

    public function handleApproval(Request $request, string $token)
    {
        $approval = ApprovalToken::where('token', $token)->firstOrFail();
        $user = $approval->user;

        $action = $request->input('action');

        $this->approvalService->handle($user, $action);

        $approval->delete();

        $card = $this->getAdminFeedbackCard($user, $action);

        return view('auth.success', [
            'card' => $card,
            'title' => $card['title']
        ]);
    }

    protected function getAdminFeedbackCard($user, string $action): array
    {
        $title = $action === 'approve'
            ? 'Sikeres jóváhagyás'
            : 'Sikeres elutasítás';

        $excerpt = $action === 'approve'
            ? "A(z) {$user->winery_name} jóváhagyása megtörtént az alábbi e-mail címen:"
            : "A(z) {$user->winery_name} elutasítása megtörtént az alábbi e-mail címen:";

        return [
            'image' => asset('images/icons/success.svg'),
            'title' => $title,
            'excerpt' => $excerpt,
            'highlighted' => $user->email,
        ];
    }
}
