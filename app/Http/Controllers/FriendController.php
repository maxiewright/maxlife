<?php

namespace App\Http\Controllers;

use App\Exceptions\FriendRequestException;
use App\Models\User;
use App\Services\FriendService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class FriendController extends Controller
{
    public function __construct(protected FriendService $friendService) {}

    public function index(Request $request): \Inertia\Response
    {
        try {
            $user = $request->user();

            // Get Friends
            $friends = $this->friendService->getFriends($user);

            // Get Pending Requests (incoming)
            $requests = $user->pendingFriendRequests()->with('user')->get();

            return Inertia::render('Friends/Index', [
                'friends' => $friends,
                'requests' => $requests,
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading friends', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to load friends. Please try again.']);
        }
    }

    /**
     * Send Friend Request
     */
    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        try {
            $validated = $request->validate([
                'email' => 'required|email|exists:users,email',
            ]);

            $recipient = User::where('email', $validated['email'])->first();

            if (! $recipient) {
                throw FriendRequestException::userNotFound();
            }

            if ($recipient->id === $request->user()->id) {
                throw FriendRequestException::cannotAddSelf();
            }

            $this->friendService->sendRequest($request->user(), $recipient);

            return back()->with('success', 'Friend request sent!');
        } catch (FriendRequestException $e) {
            return back()->withErrors(['email' => $e->getMessage()]);
        } catch (\Exception $e) {
            Log::error('Error sending friend request', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['email' => 'Failed to send friend request. Please try again.']);
        }
    }

    /**
     * Accept Request
     */
    public function update(Request $request, User $user): \Illuminate\Http\RedirectResponse
    {
        try {
            // $user is the one who SENT the request (requester)
            // $request->user() is the RECIPIENT (current user)

            // Verify that a friend request exists
            $friendship = \App\Models\Friendship::where('user_id', $user->id)
                ->where('friend_id', $request->user()->id)
                ->pending()
                ->first();

            if (! $friendship) {
                throw FriendRequestException::requestNotFound();
            }

            $this->friendService->acceptRequest($request->user(), $user);

            return back()->with('success', 'Friend request accepted!');
        } catch (FriendRequestException $e) {
            return back()->withErrors(['message' => $e->getMessage()]);
        } catch (\Exception $e) {
            Log::error('Error accepting friend request', [
                'user_id' => auth()->id(),
                'requester_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to accept friend request. Please try again.']);
        }
    }

    /**
     * Decline / Remove Friend
     */
    public function destroy(Request $request, User $user): \Illuminate\Http\RedirectResponse
    {
        try {
            $currentUser = $request->user();

            // Check if friendship exists
            $friendship = \App\Models\Friendship::where(function ($query) use ($currentUser, $user) {
                $query->where('user_id', $currentUser->id)
                    ->where('friend_id', $user->id);
            })->orWhere(function ($query) use ($currentUser, $user) {
                $query->where('user_id', $user->id)
                    ->where('friend_id', $currentUser->id);
            })->first();

            if (! $friendship) {
                throw FriendRequestException::requestNotFound();
            }

            $friendship->delete();

            return back()->with('success', 'Friend removed successfully.');
        } catch (FriendRequestException $e) {
            return back()->withErrors(['message' => $e->getMessage()]);
        } catch (\Exception $e) {
            Log::error('Error removing friend', [
                'user_id' => auth()->id(),
                'friend_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to remove friend. Please try again.']);
        }
    }
}
