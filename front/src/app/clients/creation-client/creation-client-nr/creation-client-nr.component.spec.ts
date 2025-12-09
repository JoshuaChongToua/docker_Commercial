import { ComponentFixture, TestBed } from '@angular/core/testing';

import { CreationClientNrComponent } from './creation-client-nr.component';

describe('CreationClientNrComponent', () => {
  let component: CreationClientNrComponent;
  let fixture: ComponentFixture<CreationClientNrComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [CreationClientNrComponent]
    })
    .compileComponents();

    fixture = TestBed.createComponent(CreationClientNrComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
