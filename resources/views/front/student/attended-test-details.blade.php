@php
$ct = date('Y-m-d H:i:s');
@endphp
@extends('front.layouts.main')
@push('title')
  <title>Attended Test - Mudra Education</title>
@endpush
@section('main-section')
  <main>
    <div class="container-fluid margin_60_35">
      <div class="row">

        @include('front.student.profile-sidebar')

        <div class="col-xl-10 col-lg-10">
          @if (session()->has('smsg'))
            <div class="alert alert-success alert-dismissable">
              {{ session()->get('smsg') }}
            </div>
          @endif
          @if (session()->has('emsg'))
            <div class="alert alert-danger alert-dismissable">
              {{ session()->get('emsg') }}
            </div>
          @endif
          <div style="clear:both"></div>
          <div class="pb-2">
            <div class="box_general_3">
              <div class="row">
                <table class="table table-stripe">
                  <tr>
                    <th>Scholarship</th>
                    <td><a href="javascript:void()">{{ $row->getExamDet->getScholarship->name }}</a></td>
                    <th>Exam Date</th>
                    <td>{{ getFormattedDate($row->getExamDet->exam_date, 'd M Y') }}
                    </td>
                    <th>Attended At</th>
                    <td>{{ getFormattedDate($row->attended_at, 'd M Y  h:i A') }}
                    </td>
                  </tr>
                </table>
              </div>
            </div>
            <div class="box_general_3">
              <div class="row">
                <table class="table table-striped">
                  <tr>
                    <th>No. of questions</th>
                    <td>{{ $total_question }}</td>
                    <th>Answered</th>
                    <td>{{ $answered_question }}</td>
                    <th>Not Answered</th>
                    <td>{{ $not_answered }}</td>
                  </tr>
                  <tr>
                    <th>Marked for review</th>
                    <td>{{ $marked_question }}</td>
                    <th>Marked and Answered</th>
                    <td>{{ $marked_and_answered }}</td>
                    <th>Not Visited</th>
                    <td>{{ $not_visited }}</td>
                  </tr>
                </table>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </main>
  <script>
    function showMessage(time) {
      $('#messSpan').html('Exam will start on <b>' + time + '</b>.');
    }

    function showMessage2() {
      $('#messSpan2').html("<span class='text-danger'>Payment pending , You can't joined</span>");
    }
  </script>
@endsection
