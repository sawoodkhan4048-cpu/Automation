@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-extrabold text-black">
                Create your account
            </h2>
            <p class="mt-2 text-sm text-gray-600">
                Already have an account?
                <a href="{{ route('login') }}" class="font-medium text-black hover:text-gray-800">
                    Sign in here
                </a>
            </p>
        </div>
        
        <form action="{{ route('register') }}" method="POST" class="space-y-6" x-data="{ role: 'buyer' }">
            @csrf
            
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-black mb-4">Account Information</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="first_name" class="block text-sm font-medium text-black mb-1">First Name</label>
                        <input type="text" name="first_name" id="first_name" required 
                               class="form-input @error('first_name') border-red-500 @enderror"
                               value="{{ old('first_name') }}">
                        @error('first_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="last_name" class="block text-sm font-medium text-black mb-1">Last Name</label>
                        <input type="text" name="last_name" id="last_name" required 
                               class="form-input @error('last_name') border-red-500 @enderror"
                               value="{{ old('last_name') }}">
                        @error('last_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="mt-4">
                    <label for="email" class="block text-sm font-medium text-black mb-1">Email Address</label>
                    <input type="email" name="email" id="email" required 
                           class="form-input @error('email') border-red-500 @enderror"
                           value="{{ old('email') }}">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mt-4">
                    <label for="role" class="block text-sm font-medium text-black mb-1">Account Type</label>
                    <select name="role" id="role" x-model="role" required 
                            class="form-input @error('role') border-red-500 @enderror">
                        <option value="buyer">Buyer - I want to purchase automation solutions</option>
                        <option value="seller">Seller - I want to sell automation solutions</option>
                    </select>
                    @error('role')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <div>
                        <label for="password" class="block text-sm font-medium text-black mb-1">Password</label>
                        <input type="password" name="password" id="password" required 
                               class="form-input @error('password') border-red-500 @enderror">
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-black mb-1">Confirm Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required 
                               class="form-input">
                    </div>
                </div>
            </div>
            
            <!-- Seller-specific fields -->
            <div x-show="role === 'seller'" class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-black mb-4">Seller Profile</h3>
                
                <div class="mb-4">
                    <label for="bio" class="block text-sm font-medium text-black mb-1">Bio</label>
                    <textarea name="bio" id="bio" rows="3" 
                              class="form-input @error('bio') border-red-500 @enderror"
                              placeholder="Tell us about your expertise and experience">{{ old('bio') }}</textarea>
                    @error('bio')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label for="address" class="block text-sm font-medium text-black mb-1">Address</label>
                        <input type="text" name="address" id="address" required 
                               class="form-input @error('address') border-red-500 @enderror"
                               value="{{ old('address') }}">
                        @error('address')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="city" class="block text-sm font-medium text-black mb-1">City</label>
                        <input type="text" name="city" id="city" required 
                               class="form-input @error('city') border-red-500 @enderror"
                               value="{{ old('city') }}">
                        @error('city')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="country" class="block text-sm font-medium text-black mb-1">Country</label>
                        <input type="text" name="country" id="country" required 
                               class="form-input @error('country') border-red-500 @enderror"
                               value="{{ old('country') }}">
                        @error('country')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="phone" class="block text-sm font-medium text-black mb-1">Phone (Optional)</label>
                    <input type="tel" name="phone" id="phone" 
                           class="form-input @error('phone') border-red-500 @enderror"
                           value="{{ old('phone') }}">
                    @error('phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-black mb-2">Software Expertise</label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        <label class="flex items-center">
                            <input type="checkbox" name="software_expertise[]" value="n8n" 
                                   class="h-4 w-4 text-black focus:ring-black border-gray-300 rounded"
                                   {{ in_array('n8n', old('software_expertise', [])) ? 'checked' : '' }}>
                            <span class="ml-2 text-sm text-black">n8n</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="software_expertise[]" value="make.com" 
                                   class="h-4 w-4 text-black focus:ring-black border-gray-300 rounded"
                                   {{ in_array('make.com', old('software_expertise', [])) ? 'checked' : '' }}>
                            <span class="ml-2 text-sm text-black">Make.com</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="software_expertise[]" value="ai_agents" 
                                   class="h-4 w-4 text-black focus:ring-black border-gray-300 rounded"
                                   {{ in_array('ai_agents', old('software_expertise', [])) ? 'checked' : '' }}>
                            <span class="ml-2 text-sm text-black">AI Agents</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="software_expertise[]" value="coding" 
                                   class="h-4 w-4 text-black focus:ring-black border-gray-300 rounded"
                                   {{ in_array('coding', old('software_expertise', [])) ? 'checked' : '' }}>
                            <span class="ml-2 text-sm text-black">Coding</span>
                        </label>
                    </div>
                    @error('software_expertise')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label for="experience" class="block text-sm font-medium text-black mb-1">Experience</label>
                    <textarea name="experience" id="experience" rows="3" required 
                              class="form-input @error('experience') border-red-500 @enderror"
                              placeholder="Describe your experience with automation tools">{{ old('experience') }}</textarea>
                    @error('experience')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label for="available_time_start" class="block text-sm font-medium text-black mb-1">Available Time Start</label>
                        <input type="time" name="available_time_start" id="available_time_start" 
                               class="form-input @error('available_time_start') border-red-500 @enderror"
                               value="{{ old('available_time_start') }}">
                        @error('available_time_start')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="available_time_end" class="block text-sm font-medium text-black mb-1">Available Time End</label>
                        <input type="time" name="available_time_end" id="available_time_end" 
                               class="form-input @error('available_time_end') border-red-500 @enderror"
                               value="{{ old('available_time_end') }}">
                        @error('available_time_end')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="timezone" class="block text-sm font-medium text-black mb-1">Timezone</label>
                        <select name="timezone" id="timezone" class="form-input @error('timezone') border-red-500 @enderror">
                            <option value="UTC" {{ old('timezone') == 'UTC' ? 'selected' : '' }}>UTC</option>
                            <option value="America/New_York" {{ old('timezone') == 'America/New_York' ? 'selected' : '' }}>Eastern Time</option>
                            <option value="America/Chicago" {{ old('timezone') == 'America/Chicago' ? 'selected' : '' }}>Central Time</option>
                            <option value="America/Denver" {{ old('timezone') == 'America/Denver' ? 'selected' : '' }}>Mountain Time</option>
                            <option value="America/Los_Angeles" {{ old('timezone') == 'America/Los_Angeles' ? 'selected' : '' }}>Pacific Time</option>
                            <option value="Europe/London" {{ old('timezone') == 'Europe/London' ? 'selected' : '' }}>London</option>
                            <option value="Europe/Paris" {{ old('timezone') == 'Europe/Paris' ? 'selected' : '' }}>Paris</option>
                            <option value="Asia/Tokyo" {{ old('timezone') == 'Asia/Tokyo' ? 'selected' : '' }}>Tokyo</option>
                        </select>
                        @error('timezone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div>
                    <label for="hourly_rate" class="block text-sm font-medium text-black mb-1">Hourly Rate (Optional)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">$</span>
                        <input type="number" name="hourly_rate" id="hourly_rate" step="0.01" min="0" 
                               class="form-input pl-8 @error('hourly_rate') border-red-500 @enderror"
                               placeholder="0.00" value="{{ old('hourly_rate') }}">
                    </div>
                    @error('hourly_rate')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="text-center">
                <button type="submit" class="btn-primary text-lg px-8 py-3">
                    Create Account
                </button>
            </div>
        </form>
    </div>
</div>
@endsection