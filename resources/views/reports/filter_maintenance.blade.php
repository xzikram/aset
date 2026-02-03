@extends('layouts.admin')

@section('title', 'Maintenance Report')
@section('header', 'Maintenance Report')
@section('subheader', 'Generate reports on preventive and corrective maintenance')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <form action="{{ route('reports.maintenance') }}" method="GET" target="_blank">
                <div class="p-6 space-y-6">
                    <!-- Date Range -->
                    <div>
                        <h3 class="text-sm font-medium text-gray-900 mb-3">Date Range</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="start_date" class="block text-xs font-medium text-gray-700 mb-1">Start
                                    Date</label>
                                <input type="date" name="start_date" id="start_date"
                                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                            </div>
                            <div>
                                <label for="end_date" class="block text-xs font-medium text-gray-700 mb-1">End Date</label>
                                <input type="date" name="end_date" id="end_date"
                                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Criteria -->
                    <div>
                        <h3 class="text-sm font-medium text-gray-900 mb-3">Filter Criteria</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="type" class="block text-xs font-medium text-gray-700 mb-1">Maintenance
                                    Type</label>
                                <select name="type" id="type"
                                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                                    <option value="">All Types</option>
                                    <option value="preventive">Preventive</option>
                                    <option value="corrective">Corrective</option>
                                    <option value="emergency">Emergency</option>
                                </select>
                            </div>

                            <div>
                                <label for="status" class="block text-xs font-medium text-gray-700 mb-1">Status</label>
                                <select name="status" id="status"
                                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                                    <option value="">All Statuses</option>
                                    <option value="scheduled">Scheduled</option>
                                    <option value="pending">Pending</option>
                                    <option value="in_progress">In Progress</option>
                                    <option value="completed">Completed</option>
                                    <option value="follow_up_required">Follow Up Required</option>
                                </select>
                            </div>

                            <div>
                                <label for="technician_id"
                                    class="block text-xs font-medium text-gray-700 mb-1">Technician</label>
                                <select name="technician_id" id="technician_id"
                                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                                    <option value="">All Technicians</option>
                                    @foreach($technicians as $tech)
                                        <option value="{{ $tech->id }}">{{ $tech->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="pm_plan_id" class="block text-xs font-medium text-gray-700 mb-1">Specific PM
                                    Plan</label>
                                <select name="pm_plan_id" id="pm_plan_id"
                                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                                    <option value="">Any</option>
                                    @foreach($pmPlans as $plan)
                                        <option value="{{ $plan->id }}">{{ $plan->title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-span-2">
                                <label for="reference_batch_id" class="block text-xs font-medium text-gray-700 mb-1">Batch
                                    ID (Optional)</label>
                                <input type="text" name="reference_batch_id" id="reference_batch_id"
                                    placeholder="Enter UUID if known"
                                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 sm:text-sm">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
                    <button type="submit" name="print" value="1" onclick="this.form.target='_blank'"
                        class="px-4 py-2 bg-sky-600 border border-transparent rounded-lg text-sm font-medium text-white hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-500">
                        Generate Report (Print View)
                    </button>
                    <button type="submit" name="export" value="1" onclick="this.form.target='_self'"
                        class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-500">
                        Export CSV
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection