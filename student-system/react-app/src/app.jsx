import React from "react";
import StudentList from "./StudentList";

function App() {
    return (
        <div>
            <h1> Student Dashboard</h1>
            <StudentList />
        </div>
    );
}

/*
Why Functional Components?
- Simpler syntax
- Uses hooks like useState and useEffect
- Preferred in modern React over class components
*/

export default App;
