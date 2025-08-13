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
                    <th>id</th>
                    <th>name</th>
                    <th>mobile</th>
                    <th>Email</th>
                    <th>College</th>
                    <th>Address</th>
                    <th>Age</th>
                    </tr>
                @foreach($interns as $intern)
                <tr>
                    <td>{{$intern->id}}</td>
                    <td>{{$intern->name}}</td>
                    <td>{{$intern->mobile}}</td>
                    <td>{{$intern->email}}</td>
                    <td>{{$intern->college}}</td>
                    <td>{{$intern->address}}</td>
                    <td>{{$intern->age}}</td>
                    <td><br><a href="{{route('intern.edit',$intern->id)}}" class="btn btn-success">Edit</a></td>
                </tr>
                @endforeach    
                </table>
                
        </div>
        </div>
        <a href="{{route('intern.create')}}" >Go to home page</a>
    </div>
</x-app-layout>    
    