import React, { useState, useEffect } from "react";

function StudentList() {
    const [students, setStudents] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        fetch("http://localhost:3001/api/students")
            .then((res) => res.json())
            .then((data) => {
                setStudents(data);
                setLoading(false);
            });
    }, []);

    if (loading) {
        return <p>Loading students...</p>;
    }

    return (
        <table border="1" cellPadding="8">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Student ID</th>
                    <th>Course</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                {students.map((student) => (
                    <tr key={student.id}>
                        <td>{student.full_name}</td>
                        <td>{student.student_id}</td>
                        <td>{student.course}</td>
                        <td>{student.status}</td>
                    </tr>
                ))}
            </tbody>
        </table>
    );
}

export default StudentList;
