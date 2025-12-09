import { ComponentFixture, TestBed } from '@angular/core/testing';

import { EditInfosClientComponent } from './edit-infos-client.component';

describe('EditInfosClientComponent', () => {
  let component: EditInfosClientComponent;
  let fixture: ComponentFixture<EditInfosClientComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [EditInfosClientComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(EditInfosClientComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
