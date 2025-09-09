<!-- 

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Models\AcademicYear;

use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
      public function index()
    {
        // abort_if(Gate::denies('academic_year_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $academicYears = AcademicYear::paginate(10);

        return view('admin.academicYears.index', compact('academicYears'));
    }

    public function create()
    {
        // abort_if(Gate::denies('academic_year_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.academicYears.create');
    }

    public function store(Request $request)
    {
        // abort_if(Gate::denies('academic_year_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        AcademicYear::create($data);

        return redirect()->route('admin.academicYears.index')
                         ->with('success', 'Academic Year created successfully.');
    }

    // public function show(AcademicYear $academicYear)
    // {
    //     // abort_if(Gate::denies('academic_year_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

    //     return view('admin.academicYears.show', compact('academicYear'));
    // }

    public function edit(AcademicYear $academicYear)
    {
        // abort_if(Gate::denies('academic_year_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.academicYears.edit', compact('academicYear'));
    }

    public function update(Request $request, AcademicYear $academicYear)
    {
        // abort_if(Gate::denies('academic_year_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        $academicYear->update($data);

        return redirect()->route('admin.academicYears.index')
                         ->with('success', 'Academic Year updated successfully.');
    }

    public function destroy(AcademicYear $academicYear)
    {
        // abort_if(Gate::denies('academic_year_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $academicYear->delete();

        return redirect()->route('admin.academicYears.index')
                         ->with('success', 'Academic Year deleted successfully.');
    }
} -->
