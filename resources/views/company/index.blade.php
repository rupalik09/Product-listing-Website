<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">  
                <table>
                    <tr>
                    <th>number</th>
                    <th>name</th>
                    <th>telephone</th>
                    <th>Email</th>
                    <th>location</th>
                    <th>owner</th>
                    <th>established date</th>
                    </tr>
                @foreach($companies as $company)
                <tr>
                    <td>{{$company->number}}</td>
                    <td>{{$company->name}}</td>
                    <td>{{$company->telephone}}</td>
                    <td>{{$company->email}}</td>
                    <td>{{$company->location}}</td>
                    <td>{{$company->owner}}</td>
                    <td>{{$company->establish_d}}</td>
                    <td><br><a href="{{route('company.edit',$company->id)}}" class="btn btn-success">Edit</a></td>
                </tr>
                @endforeach    
                </table>
                
        </div>
        </div>
        <a href="{{route('company.create')}}" >Go to home page</a>
    </div>
</x-app-layout>    
    